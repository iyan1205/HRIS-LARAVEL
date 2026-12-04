<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AttendanceCheckInTest extends TestCase
{
    /**
     * Migrasi lama tidak bisa dijalankan dari nol di SQLite, jadi tes ini
     * membuat tabel yang dibutuhkan saja (struktur sama dengan migrasi).
     */
    protected function setUp(): void
    {
        parent::setUp();

        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);

        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('image')->nullable();
            $table->string('session_id')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('user_id')->constrained()->onDelete('cascade');
            $table->time('jam_masuk')->nullable();
            $table->string('foto_jam_masuk')->nullable();
            $table->time('jam_keluar')->nullable();
            $table->string('foto_jam_keluar')->nullable();
            $table->enum('status', ['hadir', 'pulang'])->default('hadir');
            $table->string('ip_address')->nullable();
            $table->string('device_info')->nullable();
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function openAttendance(User $user, Carbon $at): Attendance
    {
        Carbon::setTestNow($at);
        $attendance = Attendance::create([
            'user_id' => $user->id,
            'jam_masuk' => $at,
            'status' => 'hadir',
        ]);
        Carbon::setTestNow();

        return $attendance;
    }

    public function test_web_check_in_creates_one_record(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('attendance.checkIn'))
            ->assertRedirect(route('attendance.list'))
            ->assertSessionHas('successAdd');

        $this->assertSame(1, Attendance::where('user_id', $user->id)->count());
    }

    public function test_web_second_check_in_is_rejected_while_still_checked_in(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('attendance.checkIn'));
        $this->actingAs($user)->post(route('attendance.checkIn'))
            ->assertSessionHas('error');

        $this->assertSame(1, Attendance::where('user_id', $user->id)->count());
    }

    public function test_web_check_in_allowed_after_forgotten_checkout_older_than_16_hours(): void
    {
        $user = User::factory()->create();
        $old = $this->openAttendance($user, now()->subHours(Attendance::AUTO_CLOSE_HOURS + 1));

        $this->actingAs($user)->post(route('attendance.checkIn'))
            ->assertSessionHas('successAdd');

        $this->assertSame(2, Attendance::where('user_id', $user->id)->count());
        $this->assertSame('Tidak absen pulang', $old->fresh()->total_duration);
        $this->assertNull($old->fresh()->jam_keluar);
    }

    public function test_web_night_shift_still_open_within_16_hours(): void
    {
        $user = User::factory()->create();
        $this->openAttendance($user, now()->subHours(10));

        $this->actingAs($user)->post(route('attendance.checkIn'))
            ->assertSessionHas('error');

        $this->assertSame(1, Attendance::where('user_id', $user->id)->count());
    }

    public function test_web_checkout_rejected_before_minimum_duration(): void
    {
        $user = User::factory()->create();
        $attendance = $this->openAttendance($user, now()->subMinutes(30));

        $this->actingAs($user)->post(route('attendance.checkOut'))
            ->assertSessionHas('error');

        $this->assertNull($attendance->fresh()->jam_keluar);
    }

    public function test_web_checkout_allowed_after_minimum_duration(): void
    {
        $user = User::factory()->create();
        $attendance = $this->openAttendance($user, now()->subMinutes(Attendance::MIN_CHECKOUT_MINUTES + 1));

        $this->actingAs($user)->post(route('attendance.checkOut'))
            ->assertSessionHas('successAdd');

        $this->assertNotNull($attendance->fresh()->jam_keluar);
        $this->assertSame('pulang', $attendance->fresh()->status);
    }

    public function test_web_checkout_cannot_close_auto_closed_attendance(): void
    {
        $user = User::factory()->create();
        $attendance = $this->openAttendance($user, now()->subHours(Attendance::AUTO_CLOSE_HOURS + 1));

        $this->actingAs($user)->post(route('attendance.checkOut'))
            ->assertSessionHas('error');

        $this->assertNull($attendance->fresh()->jam_keluar);
    }

    public function test_api_second_check_in_is_rejected(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->postJson('/api/attendance/check-in')->assertStatus(201);
        $this->postJson('/api/attendance/check-in')->assertStatus(400);

        $this->assertSame(1, Attendance::where('user_id', $user->id)->count());
    }

    public function test_api_checkout_rejected_before_minimum_duration(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $this->openAttendance($user, now()->subMinutes(10));

        $this->postJson('/api/attendance/check-out')->assertStatus(400);
    }

    public function test_api_check_in_allowed_after_forgotten_checkout(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $this->openAttendance($user, now()->subHours(Attendance::AUTO_CLOSE_HOURS + 2));

        $this->postJson('/api/attendance/check-in')->assertStatus(201);
    }
}

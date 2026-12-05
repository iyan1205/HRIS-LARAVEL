<?php
namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\ReportHistory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Jenssegers\Agent\Agent;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class AttendanceController extends Controller
{
    public function index()
    {
        // Cek apakah user sudah check-in dan belum check-out
        $attendance = Attendance::where('user_id', Auth::id())
                                ->open()
                                ->latest()
                                ->first();
        $totalAttendanceToday = Attendance::where('user_id', Auth::id())
        ->whereDate('created_at', Carbon::today())
        ->count();
        return view('attendance.index', compact('attendance','totalAttendanceToday'));
    }

    public function checkIn(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'foto_jam_masuk' => 'nullable|max:20048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors($validator);
        }
        $userId = Auth::id();

        // Cek cepat sebelum memproses foto
        if (Attendance::where('user_id', $userId)->open()->exists()) {
            return redirect()->route('attendance.list')->with('error', 'Anda masih check-in. Silakan check-out terlebih dahulu.');
        }

        $path = null;
        $dateFormat = now()->format('Ymd');
        $basePath = "absensi/{$dateFormat}/checkin";
        Storage::disk('public')->makeDirectory($basePath);

        if($request->file('foto_jam_masuk')){
            $manager = new ImageManager(new Driver());
            $username = Auth::user()->name;
            $name_img = $username . '_' . now()->format('His') . '_' . bin2hex(random_bytes(5)) . '.jpg';
            $img = $manager->read($request->file('foto_jam_masuk'));
            // Simpan dengan kompresi (quality 70 cukup)
            $img->toJpeg(70)->save(
               storage_path("app/public/{$basePath}/$name_img")
            );
            $path = "{$basePath}/{$name_img}";
        }
        $ipAddress = $request->ip();

        // Parsing informasi perangkat menggunakan library Jenssegers Agent
        $agent = new Agent();
        $deviceType = $agent->isMobile() ? 'Mobile' : ($agent->isTablet() ? 'Tablet' : 'Desktop');
        $platform = $agent->platform(); // Contoh: Windows, iOS, Android
        $browser = $agent->browser();   // Contoh: Chrome, Safari

        $deviceInfo = "{$deviceType} | {$platform} | {$browser}";

        // Kunci baris user agar dua request bersamaan (klik ganda / refresh
        // saat koneksi putus) tidak sama-sama lolos dan membuat 2 check-in.
        $created = DB::transaction(function () use ($userId, $ipAddress, $deviceInfo, $path) {
            User::whereKey($userId)->lockForUpdate()->first();

            if (Attendance::where('user_id', $userId)->open()->exists()) {
                return false;
            }

            Attendance::create([
                'user_id' => $userId,
                'jam_masuk' => now(),
                'ip_address' => $ipAddress,
                'device_info' => $deviceInfo,
                'foto_jam_masuk' => $path,
                'status' => 'hadir',
            ]);

            return true;
        });

        if (!$created) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            return redirect()->route('attendance.list')->with('error', 'Anda masih check-in. Silakan check-out terlebih dahulu.');
        }

        return redirect()->route('attendance.list')->with('successAdd', 'Berhasil Check-in');
    }

    public function checkOut(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'foto_jam_keluar' => 'nullable|max:20048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors($validator);
        }

        $attendance = Attendance::where('user_id', Auth::id())
                                ->open()
                                ->latest()
                                ->first();
        if (!$attendance) {
            return redirect()->route('attendance.list')->with('error', 'Data absensi tidak ditemukan.');
        }
        if ($attendance->created_at->gt(now()->subMinutes(Attendance::MIN_CHECKOUT_MINUTES))) {
            return redirect()->route('attendance.list')->with('error', 'Check-out hanya bisa dilakukan minimal ' . Attendance::MIN_CHECKOUT_MINUTES . ' menit setelah check-in.');
        }

        $path = null; 
        $dateFormat = now()->format('Ymd');
        $basePath = "absensi/{$dateFormat}/checkout";
        Storage::disk('public')->makeDirectory($basePath);

        if ($request->file('foto_jam_keluar')) {
            $manager = new ImageManager(new Driver());

            $username = Auth::user()->name;
            $name_img = $username . '_' . now()->format('His') . '_' . bin2hex(random_bytes(5)) . '.jpg';
            $img = $manager->read($request->file('foto_jam_keluar'));

            // Simpan dengan kompresi (quality 70 cukup)
            $img->toJpeg(70)->save(
                storage_path("app/public/{$basePath}/$name_img")
            );
            $path = "{$basePath}/{$name_img}";
        }

        $agent = new Agent();
        $deviceInfo = ($agent->isMobile() ? 'Mobile' : 'Desktop')
            . ' | ' . $agent->platform()
            . ' | ' . $agent->browser();

        $attendance->update([
            'jam_keluar' => now(),
            'foto_jam_keluar' => $path,
            'ip_address' => $request->ip(),
            'device_info' => $deviceInfo,
            'status' => 'pulang',
        ]);

        return redirect()->route('attendance.list')->with('successAdd', 'Check-out berhasil.');
    }

    public function list_attendance() {
        $attendance = Attendance::where('user_id', Auth::id())
                            ->orderBy('created_at', 'desc')
                            ->take(5)
                            ->get();

        return view('attendance.list', compact('attendance'));
    }

    public function find_attendance(Request $request){
        $request->validate([
            'date' => 'required|date',
        ]);
    
        // Ambil data berdasarkan tanggal
        $date = $request->input('date');
        $attendance = Attendance::where('user_id', Auth::id())
                                ->whereDate('created_at', $date)
                                ->orderBy('created_at', 'desc')
                                ->get();

        // Tampilkan view dengan hasil pencarian
        return view('attendance.list', compact('attendance'));
    }

    public function laporan() {
        return view('attendance.laporan');
    }

    public function find_attendance_report(Request $request){
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        // Ambil data berdasarkan rentang tanggal
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        ReportHistory::create([
            'user_id' => Auth::id(), // Jika user login
            'start_date' => $startDate,
            'end_date' => $endDate,
            'ip_address' => $request->ip(),
            'name' => 'Absensi'    
        ]);

        $attendance = Attendance::with('user.karyawan.jabatan') // Eager load relasi
        ->whereBetween('created_at', [$startDate, $endDate])
        ->orderBy('created_at', 'desc')
        ->get();
    
        // Tampilkan view dengan hasil pencarian
        return view('attendance.list-laporan', compact('attendance', 'startDate', 'endDate'));
    }

    public function report_history_absensi(){
        $reporthistory = ReportHistory::with('user')->where('name','Absensi')->orderBy('created_at', 'desc')->get();
        return view('attendance.report-history', compact('reporthistory'));
    }
    public function find_by() {
        $users = User::with('karyawan')->get()->mapWithKeys(function ($user) {
            return [$user->id => $user->karyawan->name ?? $user->name];
        });
        return view('attendance.findby', compact('users'));
    }

    public function find_attendance_reques(Request $request){
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $userId = $request->input('user_id');

        $attendance = Attendance::with(['user.karyawan.jabatan']) // Eager load relasi
            ->where('user_id', $userId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->get();
    
        // Tampilkan view dengan hasil pencarian
        return view('attendance.list_find', compact('attendance', 'startDate', 'endDate', 'userId'));
    }
    
}
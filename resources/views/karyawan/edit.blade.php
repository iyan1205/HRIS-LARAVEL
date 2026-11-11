@extends('layout.main')
@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Karyawan </h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('karyawan') }}">Karyawan</a></li>
                            <li class="breadcrumb-item active">Edit Karyawan</li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->
        <section class="content">
            <div class="container-fluid">
                <form action="{{ route('karyawan.update', ['id' => $karyawan->id]) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <!-- /.Karyawan -->
                        
                        <div class="col-md-6">
                            <div class="card card-success collapsed-card">
                                <div class="card-header">
                                    <h3 class="card-title">Karyawan
                                        @error('nik')
                                        <span  class="red-star">
                                                <small>{{ $message }}</small>
                                        </span>
                                        @enderror
                                    </h3> 
                                    
                                    <div class="card-tools">
                                        <button type="button" class="btn btn-tool" data-card-widget="collapse"
                                            title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="user_id">Username</label>
                                        <select class="form-control select2bs4" id="user_id" name="user_id"
                                            style="width: 100%;">
                                            @foreach ($users as $id => $name)
                                                <option value="{{ $id }}"
                                                    {{ $karyawan->user_id == $id ? 'selected' : '' }}>
                                                    {{ $name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('user_id')
                                            <small>
                                                <p class="text-danger">{{ $message }}</p>
                                            </small>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="nik">NIK</label>
                                        <input type="text" class="form-control" id="nik" name="nik"
                                            value="{{ old('nik', $karyawan->nik) }}">
                                        @error('nik')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="name">name</label>
                                        <input type="text" class="form-control" id="name" name="name"
                                            value="{{ old('name', $karyawan->name) }}">
                                        @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="jabatans">Jabatan</label>
                                        <select class="form-control select2bs4" id="jabatans" name="jabatan_id"
                                            style="width: 100%;">
                                            @foreach ($jabatans as $id => $name)
                                                <option value="{{ $id }}"
                                                    {{ $karyawan->jabatan_id == $id ? 'selected' : '' }}>
                                                    {{ $name }}
                                                    
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('jabatans')
                                            <small>
                                                <p class="text-danger">{{ $message }}</p>
                                            </small>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="departemens">Departemen</label>
                                        <select class="form-control select2bs4" id="departemens" name="departemen_id"
                                            style="width: 100%;">
                                            @foreach ($departemens as $id => $name)
                                                <option value="{{ $id }}"
                                                    {{ $karyawan->departemen_id == $id ? 'selected' : '' }}>
                                                    {{ $name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('departemens')
                                            <small>
                                                <p class="text-danger">{{ $message }}</p>
                                            </small>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="units">Instalasi/Divisi</label>
                                        <select class="form-control select2bs4" id="Unit" name="unit_id"
                                            style="width: 100%;">
                                            @foreach ($units as $id => $name)
                                                <option value="{{ $id }}"
                                                    {{ $karyawan->unit_id == $id ? 'selected' : '' }}>
                                                    {{ $name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('units')
                                            <small>
                                                <p class="text-danger">{{ $message }}</p>
                                            </small>
                                        @enderror
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="status">Status</label>
                                        <select class="form-control" name="status" id="resignSelect">
                                            <option value="active" {{ $karyawan->status == 'active' ? 'selected' : '' }}>
                                                Active
                                            </option>
                                            <option value="resign" {{ $karyawan->status == 'resign' ? 'selected' : '' }}>
                                                Resign
                                            </option>
                                        </select>
                                        @error('status')
                                            <small>
                                                <p class="text-danger">{{ $message }}</p>
                                            </small>
                                        @enderror
                                    </div>
                                    <div id="resignForm" style="display: {{ $karyawan->status == 'resign' ? 'block' : 'none' }};">
                                        <div class="form-group">
                                            <label for="resign" class="col-sm-3 col-form-label">Alasan
                                                Resign:</label>
                                            <select class="form-control" name="resign_id" id="reason">
                                                <option selected disabled>Pilih Alasan Resign</option>
                                                @foreach ($resignReasons as $id => $name)
                                                    <option value="{{ $id }}"
                                                        {{ $karyawan->resign_id == $id ? 'selected' : '' }}>
                                                        {{ $name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="tgl_resign" class="col-sm-3 col-form-label">Tanggal
                                                resign:</label>
                                            <input type="date" class="form-control" name="tgl_resign"
                                                value="{{ $karyawan->tgl_resign }}">
                                        </div>
                                    </div>
                                </div>
                                <!-- /.card-body -->
                            </div>
                            <!-- /.card -->
                        </div>
                        <!-- /.Kontak -->
                        <div class="col-md-6">
                            <div class="card card-success collapsed-card">
                                <div class="card-header">
                                    <h3 class="card-title">Kontak</h3>
    
                                    <div class="card-tools">
                                        <button type="button" class="btn btn-tool" data-card-widget="collapse"
                                            title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="nik_ktp">NIK KTP</label>
                                        <input type="number" id="nik_ktp" name="nomer_ktp"
                                            value="{{ $karyawan->nomer_ktp }}" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="npwp">Nomer NPWP</label>
                                        <input type="text" id="npwp" name="npwp"
                                            value="{{ $karyawan->npwp }}" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="telepon">Nomer Telepon</label>
                                        <input type="text" id="telepon" name="telepon"
                                            value="{{ $karyawan->telepon }}" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="alamat_ktp">Alamat</label>
                                        <input type="text" id="alamat_ktp" name="alamat_ktp"
                                            value="{{ $karyawan->alamat_ktp }}" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="npwp">Jenis Kelamin</label>
                                        <div class="form-check" style="margin-left: 10px;">
                                            <input class="form-check-input" type="radio" id="L" name="gender" value="L" {{ $karyawan->gender === 'L' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="L">Laki - Laki</label>
                                            <input class="form-check-input" type="radio" id="P" name="gender" value="P" {{ $karyawan->gender === 'P' ? 'checked' : '' }}  
                                                style="margin-left: 6px;">
                                            <label class="form-check-label" for="P"
                                                style="margin-left: 24px;">Perempuan</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Status Perkawinan</label>

                                        <div class="form-check" style="margin-left: 10px;">

                                            <input class="form-check-input"
                                                type="radio"
                                                id="Menikah"
                                                name="status_ktp"
                                                value="Menikah"
                                                {{ $karyawan->status_ktp == 'Menikah' ? 'checked' : '' }}>

                                            <label class="form-check-label" for="Menikah">
                                                Menikah
                                            </label>

                                            <input class="form-check-input"
                                                type="radio"
                                                id="Belum Menikah"
                                                name="status_ktp"
                                                value="Belum Menikah"
                                                {{ $karyawan->status_ktp == 'Belum Menikah' ? 'checked' : '' }}
                                                style="margin-left: 6px;">

                                            <label class="form-check-label" for="Belum Menikah"
                                                style="margin-left: 24px;">
                                                Belum Menikah
                                            </label>

                                            <input class="form-check-input"
                                                type="radio"
                                                id="Janda"
                                                name="status_ktp"
                                                value="Janda"
                                                {{ $karyawan->status_ktp == 'Janda' ? 'checked' : '' }}
                                                style="margin-left: 6px;">

                                            <label class="form-check-label" for="Janda"
                                                style="margin-left: 24px;">
                                                Janda
                                            </label>
                                            <input class="form-check-input"
                                                type="radio"
                                                id="Duda"
                                                name="status_ktp"
                                                value="Duda"
                                                {{ $karyawan->status_ktp == 'Duda' ? 'checked' : '' }}
                                                style="margin-left: 6px;">

                                            <label class="form-check-label" for="Duda"
                                                style="margin-left: 24px;">
                                                Duda
                                            </label>


                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="tempatLahir">Tempat Lahir</label>
                                        <input type="text" class="form-control" name="tempat_lahir"
                                            value="{{ $karyawan->tempat_lahir }}">
                                    </div>
                                    <div class="form-group">
                                        <label for="tanggalLahir">Tanggal Lahir</label>
                                        <input type="date" class="form-control" name="tanggal_lahir"
                                            value="{{ $karyawan->tanggal_lahir }}">
                                    </div>
    
                                </div>
                                <!-- /.card-body -->
                            </div>
                            <!-- /.card -->
                        </div>
                        <!-- /.Pendidikan -->
                        <div class="col-md-6">
                            <div class="card card-success collapsed-card">
                                <div class="card-header">
                                    <h3 class="card-title">Pendidikan</h3>
                                    <div class="card-tools">
                                        <button type="button" class="btn btn-tool" data-card-widget="collapse"
                                            title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="institusi">Nama Institusi</label>
                                        <input type="text" id="institusi" name="institusi"
                                            value="{{ $karyawan->pendidikan->institusi ?? '' }}" class="form-control">
                                        @error('institusi')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="pendidikan_terakhir">Pendidikan Terakhir</label>
                                        <input type="text" class="form-control" id="pendidikan_terakhir"
                                            name="pendidikan_terakhir"
                                            value="{{ $karyawan->pendidikan->pendidikan_terakhir ?? '' }}">
                                        @error('pendidikan_terakhir')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="tahunLulus">Tahun Lulus</label>
                                        <input type="text" class="form-control" id="tahunLulus" name="tahun_lulus"
                                            value="{{ $karyawan->pendidikan->tahun_lulus }}">
                                        @error('tahunLulus')
                                            <small>
                                                <p class="text-danger">{{ $message }}</p>
                                            </small>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="nomer_ijazah">Nomer Ijazah</label>
                                        <input type="text" class="form-control" id="nomer_ijazah" name="nomer_ijazah"
                                            value="{{ $karyawan->pendidikan->nomer_ijazah }}">
                                        @error('nomer_ijazah')
                                            <small>
                                                <p class="text-danger">{{ $message }}</p>
                                            </small>
                                        @enderror
                                    </div>
    
                                </div>
                                <!-- /.card-body -->
                            </div>
                            <!-- /.card -->
                        </div>
                        <!-- /.Kontrak Karyawan -->
                        <div class="col-md-6">
                            <div class="card card-success collapsed-card">
                                <div class="card-header">
                                    <h3 class="card-title">Kontrak Karyawan</h3>
                                    <div class="card-tools">
                                        <button type="button" class="btn btn-tool" data-card-widget="collapse"
                                            title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body" id="kontrak-container">
                                    <div class="form-group">
                                        <label for="status_karyawan">Status Karyawan</label>
                                        <select class="form-control" name="status_karyawan" id="status_karyawan">
                                            <option value="kontrak" {{ $karyawan->status_karyawan == 'kontrak' ? 'selected' : '' }}>
                                                Kontrak
                                            </option>
                                            <option value="kartap" {{ $karyawan->status_karyawan == 'kartap' ? 'selected' : '' }}>
                                                Karyawan Tetap
                                            </option>
                                            <option value="fulltime" {{ $karyawan->status_karyawan == 'fulltime' ? 'selected' : '' }}>
                                                Fulltime
                                            </option>
                                            <option value="parttime" {{ $karyawan->status_karyawan == 'parttime' ? 'selected' : '' }}>
                                                Parttime
                                            </option>
                                        </select>
                                        @error('status_karyawan')
                                            <small>
                                                <p class="text-danger">{{ $message }}</p>
                                            </small>
                                        @enderror
                                    </div>
                                    <div class="form-group" id="tgl_kartap_group" style="display: {{ $karyawan->status_karyawan == 'kartap' ? 'block' : 'none' }};">
                                        <label for="tgl_kartap" name="tgl_kartap">Tanggal Kartap</label>
                                        <input type="date" class="form-control" id="tgl_kartap"
                                            name="tgl_kartap" value="{{ $karyawan->tgl_kartap }}" required>
                                        @error('tgl_kartap')
                                            <small>
                                                <p class="text-danger">{{ $message }}</p>
                                            </small>
                                        @enderror
                                    </div>
                                    @foreach ($karyawan->kontrak as $index => $kontrak)
                                    <div class="form-group kontrak">
                                                                        
                                        <input type="hidden" name="kontrak[{{ $index }}][id]" value="{{ $kontrak->id }}">
                                        <label for="tanggal_mulai_{{ $index }}">Tanggal Mulai - {{ $kontrak->deskripsi_kontrak }}</label>
                                        <input type="date" class="form-control" id="tanggal_mulai_{{ $index }}"
                                               name="kontrak[{{ $index }}][tanggal_mulai]"
                                               value="{{ old('kontrak.' . $index . '.tanggal_mulai', $kontrak->tanggal_mulai) }}" required>
                                
                                        <label for="tanggal_selesai_{{ $index }}">Tanggal Selesai</label>
                                        <input type="date" class="form-control" id="tanggal_selesai_{{ $index }}"
                                               name="kontrak[{{ $index }}][tanggal_selesai]"
                                               value="{{ old('kontrak.' . $index . '.tanggal_selesai', $kontrak->tanggal_selesai) }}" required>
                                
                                        <!-- Tombol Hapus -->
                                        <button type="button" class="btn btn-danger btn-sm mt-2 remove-kontrak-btn"
                                            data-index="{{ $index }}" data-id="{{ $kontrak->id }}">Hapus</button>
                                    </div>
                                @endforeach
                                
                                </div>
                                <div class="card-footer">
                                    <button type="button" class="btn btn-success" id="add-kontrak-btn">Tambah Kontrak</button>
                                </div>
                                <!-- /.card-body -->
                            </div>
                            <!-- /.card -->
                        </div>
                        <!-- /.Pelatihan -->
                        <div class="col-md-6">
                            <div class="card card-success collapsed-card">
                                <div class="card-header">
                                    <h3 class="card-title">Pelatihan</h3>
                                    <div class="card-tools">
                                        <button type="button" class="btn btn-tool" data-card-widget="collapse"
                                            title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body" id="pelatihan-container">
                                    <div class="form-group">
                                        <label for="pelatihan">Pelatihan</label>
                                        <div class="select2-purple">
                                            <select class="select2" multiple="multiple" data-placeholder="Pilih Pelatihan" name="pelatihan[]" id="pelatihan" data-dropdown-css-class="select2-purple"
                                                style="width: 100%;">
                                                @foreach($pelatihans as $pelatihan)
                                                <option value="{{ $pelatihan->id }}" {{ $karyawan->pelatihans->contains($pelatihan->id) ? 'selected' : '' }}>
                                                    {{ $pelatihan->name }}
                                                </option>
                                            @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div id="pelatihan-details">
                                        @foreach($karyawan->pelatihans as $pelatihan)
                                        <div class="form-group pelatihan-group" id="pelatihan-{{ $pelatihan->id }}-details">
                                            <!-- Edit Nama Pelatihan -->
                                            <label for="name_{{ $pelatihan->id }}">Nama Pelatihan untuk {{ $pelatihan->name }}</label>
                                            <input type="text" name="nama_pelatihan[{{ $pelatihan->id }}]" value="{{ $pelatihan->pivot->name ?? $pelatihan->name }}" class="form-control" disabled>
                                
                                            <!-- Tanggal Expired Pelatihan -->
                                            <label for="tanggal_expired_{{ $pelatihan->id }}">Tanggal Expired untuk {{ $pelatihan->name }}</label>
                                            <input type="date" name="tanggal_expired[{{ $pelatihan->id }}]" value="{{ $pelatihan->pivot->tanggal_expired ?? '' }}" class="form-control">
                                
                                            <!-- File Upload Pelatihan -->
                                            <label for="file_{{ $pelatihan->id }}">File Sertifikat untuk {{ $pelatihan->name }}</label>
                                            @if ($pelatihan->pivot->file)
                                                <a href="{{ Storage::url($pelatihan->pivot->file) }}" target="_blank" >Lihat file saat ini</a>
                                            @endif
                                            <input type="file" name="file[{{ $pelatihan->id }}]" class="form-control" accept=".pdf">
                                            @error('file.*')
                                            <small>
                                                <p class="text-danger">{{ $message }}</p>
                                            </small>
                                        @enderror
                                        <hr style="border: 2px solid #000;">
                                        </div>
                                        @endforeach
                                    </div>
                                
                                    <!-- Button to Add New Pelatihan -->
                                <button type="button" id="add-pelatihan" class="btn btn-primary">Pelatihan Baru</button>

                                <!-- Hidden field to track if the user adds a new pelatihan -->
                                <input type="hidden" name="add_pelatihan" value="false" id="add_pelatihan_flag">

                                <div  class="card-body"  id="new-pelatihan-container">
                                    <!-- Form elements for new pelatihan will be dynamically added here -->
                                </div>
                                </div>
                                <!-- /.card-body -->
                            </div>
                            <!-- /.card -->
                        </div>
                        <!-- /.Paramedis -->
                        <div class="col-md-6">
                            <div class="card card-success collapsed-card">
                                <div class="card-header">
                                    <h3 class="card-title">Paramedis</h3>
                                    <div class="card-tools">
                                        <button type="button" class="btn btn-tool" data-card-widget="collapse"
                                            title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="no str" class="form-label">Nomer
                                            STR</label>
                                        <input type="text" class="form-control" id="nomer_str" value="{{ $karyawan->pendidikan->nomer_str }}"
                                            placeholder="Nomer STR" name="nomer_str">
                                    </div>
                                    <div class="form-group">
                                        <label for="expired str" class="form-label">Masa Berlaku STR</label>
                                        <input type="text" placeholder="expired" class="form-control" id="exp_str" value="{{ $karyawan->pendidikan->exp_str }}"
                                            name="exp_str">
                                    </div>
                                    <div class="form-group">
                                        <label for="profesi" class="form-label">Profesi</label>
                                        <input type="text" class="form-control" id="profesi"
                                            name="profesi" placeholder="Profesi" value="{{ $karyawan->pendidikan->profesi }}">
                                        @error('profesi')
                                            <small>{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="cert profesi" class="form-label">Sertifikat
                                            Profesi</label>
                                        <input type="text" class="form-control"
                                            id="cert_profesi" name="cert_profesi"
                                            placeholder="Sertifikat Profesi" value="{{ $karyawan->pendidikan->cert_profesi }}">
                                        @error('cert_profesi')
                                            <small>{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="no sip" class="form-label">Nomer SIP</label>
                                        <input type="text" class="form-control" id="nomer_sip" placeholder="Nomer SIP" name="nomer_sip" value="{{ $karyawan->pendidikan->nomer_sip }}">
                                    </div>
                                    <div class="form-group">
                                        <label for="tgl_terbit_sip" class="form-label">Tanggal Terbit SIP</label>
                                        <input type="date" class="form-control" id="tgl_terbit_sip" placeholder="Nomer SIP" name="tgl_terbit_sip" value="{{ $karyawan->pendidikan->tgl_terbit_sip }}">
                                    </div>
                                    <div class="form-group">
                                        <label for="expired sip" class="form-label">Masa Berlaku SIP</label>
                                        <input type="date" class="form-control" id="exp_sip" name="exp_sip" value="{{ $karyawan->pendidikan->exp_sip }}">
                                    </div>
                                </div> <!-- /.card-body -->
                            </div> <!-- /.card -->
                        </div> <!-- /.col -->
                    </div> <!-- /.row -->
                    <div class="row">
                        <div class="col-12">
                            <a href="{{ route('karyawan') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary float-right">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
            
        </section> <!-- /.content -->
    </div> <!-- /.container-wrapper -->

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Show input fields when pelatihan is selected
        $('#pelatihan').on('change', function() {
            var selected = $(this).val();
            $('.pelatihan-group').hide(); // Hide all
            selected.forEach(function(id) {
                if ($('#pelatihan-' + id + '-details').length) {
                    // Show existing pelatihan details
                    $('#pelatihan-' + id + '-details').show();
                } else {
                    // Add new pelatihan details if not already present
                    addPelatihanDetails(id);
                }
            });
        });
    
        // Initially show fields for already selected pelatihan
        $(document).ready(function() {
            var selected = $('#pelatihan').val();
            selected.forEach(function(id) {
                if ($('#pelatihan-' + id + '-details').length) {
                    $('#pelatihan-' + id + '-details').show(); // Show existing selected on load
                }
            });
        });
    
        // Function to add new pelatihan details dynamically
        function addPelatihanDetails(id) {
            var pelatihanName = $('#pelatihan option[value="' + id + '"]').text().trim(); // Get selected pelatihan name
            var pelatihanDetails = `
                <div class="form-group pelatihan-group" id="pelatihan-` + id + `-details">
                    <!-- Edit Nama Pelatihan -->
                    <label for="name_` + id + `">Nama Pelatihan untuk ` + pelatihanName + `</label>
                    <input type="text" name="nama_pelatihan[` + id + `]" value="` + pelatihanName + `" class="form-control" disabled>
                    
                    <!-- Tanggal Expired Pelatihan -->
                    <label for="tanggal_expired_` + id + `">Tanggal Expired untuk ` + pelatihanName + `</label>
                    <input type="date" name="tanggal_expired[` + id + `]" class="form-control">
                    
                    <!-- File Upload Pelatihan -->
                    <label for="file_` + id + `">File Sertifikat untuk ` + pelatihanName + `</label>
                    <input type="file" name="file[` + id + `]" class="form-control" accept=".pdf">
                    <hr style="border: 2px solid #000;">
                </div>
            `;
            $('#pelatihan-details').append(pelatihanDetails);
        }
    
        // Add new Pelatihan input field
        $('#add-pelatihan').on('click', function() {
            // Set the flag to true when new pelatihan is added
            $('#add_pelatihan_flag').val('true');
    
            var newPelatihanFields = `
                <div class="form-group new-pelatihan-div">
                    <input type="text" name="new_pelatihan[]" class="form-control mb-2 new-pelatihan" placeholder="Nama Pelatihan Baru" required>
                    <label for="new_tanggal_expired[]">Tanggal Expired Pelatihan Baru</label>
                    <input type="date" name="new_tanggal_expired[]" class="form-control mb-2 new-expired">
                    <label for="new_file[]">File Sertifikat Pelatihan Baru</label>
                    <input type="file" name="new_file[]" class="form-control mb-2 new-file" accept=".pdf">
                    <!-- Cancel button to remove the new pelatihan div -->
                    <button type="button" class="btn btn-danger remove-pelatihan-btn">Batal</button>
                    <hr style="border: 2px solid #000;">
                </div>
            `;
            $('#new-pelatihan-container').append(newPelatihanFields);
        });
    
        // Function to remove the new pelatihan fieldset
        $(document).on('click', '.remove-pelatihan-btn', function() {
            $(this).closest('.new-pelatihan-div').remove();
        });
    </script>
      <script>
        document.getElementById('resignSelect').addEventListener('change', function() {
            var resignForm = document.getElementById('resignForm');
            if (this.value === 'resign') {
                resignForm.style.display = 'block';
            } else {
                resignForm.style.display = 'none';
            }
        });
    </script>
 <script>
    document.addEventListener('DOMContentLoaded', function () {
    let kontrakCount = {{ $karyawan->kontrak->count() }};
    const kontrakContainer = document.getElementById('kontrak-container');
    function checkDuplicate() {
        let selectedValues = [];
        let isDuplicate = false;

        document.querySelectorAll('select[name^="kontrak["]').forEach(select => {
            if (selectedValues.includes(select.value)) {
                isDuplicate = true;
                select.classList.add('is-invalid');
            } else {
                select.classList.remove('is-invalid');
                selectedValues.push(select.value);
            }
        });

        return isDuplicate;
    }
    // Fungsi untuk menambahkan kontrak baru
    document.getElementById('add-kontrak-btn').addEventListener('click', function () {
        const newIndex = kontrakCount++;
        const newKontrak = `
            <div class="form-group kontrak" id="kontrak_${newIndex}">
                <label for="deskripsi_kontrak_${newIndex}">Deskripsi Kontrak</label>
                <select class="form-control select2bs4" id="deskripsi_kontrak_${newIndex}"
                    name="kontrak[${newIndex}][deskripsi_kontrak]" required>
                    <option value="Kontrak Pertama">Kontrak Pertama</option>
                    <option value="Kontrak Kedua">Kontrak Kedua</option>
                    <option value="Kontrak Ketiga">Kontrak Ketiga</option>
                    <option value="Kontrak Keempat">Kontrak Keempat</option>
                </select>
                
                <label for="tanggal_mulai_${newIndex}">Tanggal Mulai</label>
                <input type="date" class="form-control" id="tanggal_mulai_${newIndex}"
                    name="kontrak[${newIndex}][tanggal_mulai]" required>

                <label for="tanggal_selesai_${newIndex}">Tanggal Selesai</label>
                <input type="date" class="form-control" id="tanggal_selesai_${newIndex}"
                    name="kontrak[${newIndex}][tanggal_selesai]" required>

                <!-- Tombol Batal untuk kontrak baru -->
                <button type="button" class="btn btn-warning btn-sm mt-2 remove-kontrak-btn"
                    data-new="true">Batal</button>
            </div>
        `;
        kontrakContainer.insertAdjacentHTML('beforeend', newKontrak);
    });

     // Cek Duplikasi saat Pilihan diubah
     kontrakContainer.addEventListener('change', function (e) {
        if (e.target && e.target.matches('.kontrak-select')) {
            if (checkDuplicate()) {
                e.target.closest('.kontrak').querySelector('.duplicate-warning').classList.remove('d-none');
            } else {
                e.target.closest('.kontrak').querySelector('.duplicate-warning').classList.add('d-none');
            }
        }
    });

    // Menambahkan event untuk tombol hapus/batal
    kontrakContainer.addEventListener('click', function (e) {
        if (e.target && e.target.matches('.remove-kontrak-btn')) {
            const kontrakDiv = e.target.closest('.kontrak');

            if (e.target.dataset.new === "true") {
                // Jika kontrak baru (belum ada di database), cukup hapus dari tampilan
                kontrakDiv.remove();
            } else {
                // Jika kontrak ada di database, sembunyikan dan tambahkan input hidden untuk hapus di backend
                const id = e.target.dataset.id;
                if (id) {
                    kontrakDiv.insertAdjacentHTML('beforeend', `<input type="hidden" name="kontrak_hapus[]" value="${id}">`);
                    kontrakDiv.style.display = 'none';
                }
            }
        }
    });
});

</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const statusKaryawan = document.getElementById('status_karyawan');
        const tglKartapGroup = document.getElementById('tgl_kartap_group');
        const tglKartap = document.getElementById('tgl_kartap');

        function toggleTanggalKartap() {
            if (statusKaryawan.value === 'kartap') {
                tglKartapGroup.style.display = 'block';
                tglKartap.setAttribute('required', 'required'); // wajib diisi hanya kalau status = kartap
            } else {
                tglKartapGroup.style.display = 'none';
                tglKartap.value = '';
                tglKartap.removeAttribute('required'); // PENTING: lepas required saat disembunyikan
            }
        }

        // Saat halaman pertama kali dibuka
        toggleTanggalKartap();

        // Saat status karyawan berubah
        statusKaryawan.addEventListener('change', toggleTanggalKartap);
    });
</script>
@endsection

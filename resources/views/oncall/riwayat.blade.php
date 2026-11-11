@extends('layout.main')
@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Riwayat On Call: <b>{{ $user->karyawan->name ?? 'Admin'}}</b></h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('oncall') }}">On Call</a></li>
                            <li class="breadcrumb-item active">Riwayat On Call</li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                
                            </div>
                            
                            <!-- /.card-header -->
                            <div class="card-body ">
                                <table class="table table-bordered table-hover" id="allTable">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Kode Pengajuan</th>
                                            <th>Tanggal Mulai</th>
                                            <th>Tanggal Akhir</th>
                                            <th>Total Jam</th>
                                            <th>Keterangan</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($oncalls as $oncall)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td style="text-align: center;"> <span class="badge bg-info"><b>OC-{{ $oncall->id }}</b></span></td>
                                                <td>{{ \Carbon\Carbon::parse($oncall->start_date)->format('d/m/Y H:i') }}
                                                </td>
                                                <td>{{ \Carbon\Carbon::parse($oncall->end_date)->format('d/m/Y H:i') }}
                                                </td>
                                                <td>{{ $oncall->interval }} </td>
                                                <td>{{ $oncall->keterangan }} </td>
                                                <td>
                                                    @if($oncall->status == 'rejected')
                                                        <span class="badge bg-danger">
                                                            <a href="" title="Alasan Reject" data-toggle="modal" data-target="#modal-lg{{ $oncall->id }}">{{ $oncall->status }}</a>
                                                        </span>
                                                    @elseif($oncall->status == 'approved')
                                                        <span class="badge bg-success">
                                                            <a href="" title="Detail" data-toggle="modal" data-target="#modal-detail{{ $oncall->id }}">{{ $oncall->status }}</a>
                                                        </span>
                                                    @endif
                                                </td>
                                              
                                            </tr>
                                            <div class="modal fade" id="modal-lg{{ $oncall->id }}">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">Detail Status</h4>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                            <div class="modal-body">
                                                                <div class="form-group">
                                                                    <label for="">Updated by</label>
                                                                    <input type="text" class="form-control" value="{{ $oncall->updated_by }}" readonly> 
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="">Updated at</label>
                                                                    <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($oncall->updated_at)->format('d/m/Y H:i:s') }}" readonly> 
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="alasan_reject">Alasan Reject</label>
                                                                    <textarea class="form-control" id="alasan_reject{{ $oncall->id }}" name="alasan_reject" rows="3" disabled> {{ $oncall->alasan_reject }}</textarea>
                                                                </div>

                                                            </div>
                                                            <div class="modal-footer justify-content-between">
                                                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                            </div>
                                                    </div>
                                                    <!-- /.modal-content -->
                                                </div>
                                                <!-- /.modal-dialog -->
                                            </div>
                                             <div class="modal fade" id="modal-detail{{ $oncall->id }}">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content bg-default">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">Detail Persetujuan</h4>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="form-row">
                                                                <div class="form-group col-md-6">
                                                                    <label for="">Atasan Langsung</label>
                                                                    <div class="input-group">
                                                                        <input type="text" class="form-control" value="{{ $oncall->updated_by_atasan }}" readonly>
                                                                            <div class="input-group-append">
                                                                                <span class="input-group-text bg-success text-white">
                                                                                    <i class="fas fa-check"></i>
                                                                                </span>
                                                                            </div>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group col-md-6">
                                                                    <label for="">Diperbarui pada:</label>
                                                                    <input type="text" class="form-control" value="{{ $oncall->updated_at_atasan ? \Carbon\Carbon::parse($oncall->updated_at_atasan)->format('d/m/Y H:i:s') : 'Belum Diperbarui' }}" readonly>
                                                                </div>
                                                            </div>
                                                            <div class="form-row">
                                                                <div class="form-group col-md-6">
                                                                    <label for="">Manager</label>
                                                                    <div class="input-group">
                                                                        <input type="text" class="form-control" value="{{ $oncall->updated_by }}" readonly>
                                                                            <div class="input-group-append">
                                                                                <span class="input-group-text bg-success text-white">
                                                                                    <i class="fas fa-check"></i>
                                                                                </span>
                                                                            </div>
                                                                    </div> 
                                                                </div>
                                                                <div class="form-group col-md-6">
                                                                    <label for="">Diperbarui pada:</label>
                                                                    <input type="text" class="form-control" value="{{ $oncall->updated_at ? \Carbon\Carbon::parse($oncall->updated_at)->format('d/m/Y H:i:s') : 'Belum Diperbarui' }}" readonly>
                                                                </div>
                                                            </div>
                                                            
                                                        </div>
                                                        <div class="modal-footer justify-content-between">
                                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                    </div>
                                                    <!-- /.modal-content -->
                                                </div>
                                                <!-- /.modal-dialog -->
                                            </div>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                </div>
                <!-- /.row (main row) -->
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
    
@endsection

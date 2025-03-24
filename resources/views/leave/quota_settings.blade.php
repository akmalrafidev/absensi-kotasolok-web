@extends('layouts.main')

@section('container')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Atur Kuota Cuti Pegawai</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Atur Kuota Cuti Pegawai</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <section class="col-lg-12 connectedSortable">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Daftar Kuota Cuti Pegawai</h3>
                            </div>
                            <div class="card-body">
                                <table id="quotaTable" class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>NIP</th>
                                            <th>Nama</th>
                                            <th>Kuota Tahun Ini</th>
                                            <th>Kuota Tahun Lalu</th>
                                            <th>Kuota 2 Tahun Lalu</th>
                                            <th>Total Kuota</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($users as $user)
                                            @php
                                                $totalQuota = $user->user_n0_leave_quota + $user->user_n1_leave_quota + $user->user_n2_leave_quota;
                                            @endphp
                                            <tr>
                                                <td>{{ $user->user_nip }}</td>
                                                <td>{{ $user->user_first_name }} {{ $user->user_last_name }}</td>
                                                <td>{{ $user->user_n0_leave_quota }} hari</td>
                                                <td>{{ $user->user_n1_leave_quota }} hari</td>
                                                <td>{{ $user->user_n2_leave_quota }} hari</td>
                                                <td>
                                                    <span class="badge {{ $totalQuota <= 12 ? 'badge-warning' : 'badge-success' }}">
                                                        {{ $totalQuota }} hari
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('leave.quota.edit', $user->user_id) }}"
                                                       class="btn btn-primary {{ $totalQuota > 24 ? 'disabled' : '' }}">
                                                        <i class="fas fa-edit"></i> Atur Kuota
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>NIP</th>
                                            <th>Nama</th>
                                            <th>Kuota Tahun Ini</th>
                                            <th>Kuota Tahun Lalu</th>
                                            <th>Kuota 2 Tahun Lalu</th>
                                            <th>Total Kuota</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            $("#quotaTable").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "colvis"]
            }).buttons().container().appendTo('#quotaTable_wrapper .col-md-6:eq(0)');
        });
    </script>
@endpush

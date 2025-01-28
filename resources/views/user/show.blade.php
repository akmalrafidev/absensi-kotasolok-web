@extends('layouts.main')

@section('container')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Detail Data Pegawai</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Detail Data Pegawai</li>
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
                                <h3 class="card-title">Data Detail dari <span
                                        style="font-weight: bold">{{ $employee->user_first_name }}
                                        {{ $employee->user_last_name }}</span></h3>
                            </div>
                            <div class="card-body">
                                <dl class="row">
                                    <dt class="col-sm-4">Foto Pegawai</dt>
                                    <dd class="col-sm-8">
                                        <img class="img-fluid" src="{{ asset('storage/' . $employee->user_photo_url) }}"
                                            alt="Foto pegawai..." style="max-height: 300px; object-fit: contain;">
                                    </dd>
                                    <dt class="col-sm-4">Nomor Identitas Pegawai</dt>
                                    <dd class="col-sm-8">{{ $employee->user_nip }}</dd>
                                    <dt class="col-sm-4">Nama Lengkap</dt>
                                    <dd class="col-sm-8">{{ $employee->user_first_name }}
                                        {{ $employee->user_last_name }}</dd>
                                    {{-- <dd class="col-sm-8 offset-sm-4">Donec id elit non mi porta gravida at eget metus.</dd> --}}
                                    <dt class="col-sm-4">Email</dt>
                                    <dd class="col-sm-8">{{ $employee->email }}</dd>
                                    <dt class="col-sm-4">Nomor Telepon</dt>
                                    <dd class="col-sm-8">{{ $employee->user_phone_number }}</dd>
                                    <dt class="col-sm-4">Unit Kerja</dt>
                                    <dd class="col-sm-8">{{ $employee->workUnits->work_unit_name }}
                                    <dt class="col-sm-4">Bagian</dt>
                                    <dd class="col-sm-8">{{ $employee->jobTitle->job_title_name }}
                                    <dt class="col-sm-4">Periode Bekerja</dt>
                                    <dd class="col-sm-8">{{ $employee->workPeriod() }}
                                    </dd>
                                </dl>
                                <hr>
                                <h3>Riwayat Presensi</h3>
                                <table id="userAttendanceTable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Jam Masuk</th>
                                            <th>Status Jam Masuk</th>
                                            <th>Jam Keluar</th>
                                            <th>Status Jam Keluar</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Rows will be populated dynamically -->

                                        @foreach ($employee->attendances as $attendance)
                                            <tr>
                                                <td>{{ $attendance->attendance_entry_time }}</td>
                                                <td>{{ $attendance->attendance_entry_status }}</td>
                                                <td>{{ $attendance->attendance_exit_time ?? 'Belum ada data' }}</td>
                                                <td>{{ $attendance->attendance_exit_status ?? 'Belum ada data' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>Jam Keluar</th>
                                            <th>Status Jam Masuk</th>
                                            <th>Jam Masuk</th>
                                            <th>Status Jam Keluar</th>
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
        document.addEventListener("DOMContentLoaded", function() {
            // Initialize DataTable
            const table = $("#userAttendanceTable").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
            });
        });
    </script>
@endpush

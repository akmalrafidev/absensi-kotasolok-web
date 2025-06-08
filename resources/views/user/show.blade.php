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
                                        @if (file_exists(public_path('storage/' . $employee->user_photo_url)))
                                            <img class="img-fluid" src="{{ asset('storage/' . $employee->user_photo_url) }}"
                                                alt="Foto pegawai..." style="max-height: 300px; object-fit: contain;">
                                        @else
                                            <p>Foto tidak ditemukan.</p>
                                        @endif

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
                                    <dt class="col-sm-4">Unit dan Bagian Kerja</dt>
                                    <dd class="col-sm-8">{{ $employee->orgUnit->org_unit_name }}
                                    {{-- <dt class="col-sm-4">Bagian</dt>
                                    <dd class="col-sm-8">{{ $employee->jobTitle->job_title_name }} --}}
                                    <dt class="col-sm-4">Periode Bekerja</dt>
                                    <dd class="col-sm-8">{{ $employee->workPeriod() }}
                                    </dd>
                                </dl>
                                <hr>
                                <h3>Riwayat Presensi</h3>
                                <div class="row">
                                            <a href="{{ route('employee.attendance-recap', ['userId' => $employee->user_id]) }}" target="_blank" class="btn btn-info mr-2">
                                                <i class="far fa-calendar-alt"></i> Print Rekap Presensi
                                            </a>
                                        </div>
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
                                                <td>{{ $attendance->attendance_entry_time ?? "Tidak ada data" }}</td>
                                                <td>{{ $attendance->getTranslatedStatusAttribute() }}</td>
                                                <td>{{ $attendance->attendance_exit_time ?? 'Belum ada data' }}</td>
                                                <td>{{ $attendance->getTranslatedExitStatusAttribute() ?? 'Belum ada data' }}</td>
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
                                <hr>
                                <h3 class="pt-2">Riwayat Persetujuan Cuti</h3>
                                <table id="userLeaveTable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Tanggal Mulai</th>
                                            <th>Tanggal Selesai</th>
                                            <th>Jenis Cuti</th>
                                            <th>Alamat Cuti</th>
                                            <th>Nomor Telepon</th>
                                            <th>Status</th>
                                            <th>Persetujuan Kadis</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($leaveHistories as $leave)
                                            <tr>
                                                <td>{{ $leave->leave_history_from ?? 'N/A' }}</td>
                                                <td>{{ $leave->leave_history_to ?? 'N/A' }}</td>
                                                <td>{{ $leave->getTranslatedLeaveTypeAttribute() ?? 'N/A' }}</td>
                                                <td>{{ $leave->leave_history_address ?? 'N/A' }}</td>
                                                <td>{{ $leave->leave_history_phone ?? 'N/A' }}</td>
                                                <td>
                                                    <span
                                                        class="badge
                            @if ($leave->leave_history_status === 'In Review') badge-info
                            @elseif($leave->leave_history_status === 'Approved') badge-success
                            @elseif($leave->leave_history_status === 'Rejected') badge-danger
                            @else badge-secondary @endif">
                                                        {{ $leave->getTranslatedLeaveStatusAttribute() }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge
                            @if ($leave->leave_history_head_of_department_approval === 'In Review') badge-info
                            @elseif($leave->leave_history_head_of_department_approval === 'Approved') badge-success
                            @elseif($leave->leave_history_head_of_department_approval === 'Rejected') badge-danger
                            @else badge-secondary @endif">
                                                        {{ $leave->getTranslatedLeaveHeadOfDepartmentStatusAttribute() }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('leave.edit', ['leaveId' => $leave->leave_history_id]) }}"
                                                        class="btn btn-primary btn-block">
                                                        <i class="fa fa-bell"></i> Lihat Detail
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center">Tidak ada data cuti</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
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
            $("#userAttendanceTable").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
            });

            // ✅ Initialize Leave Table
            $("#userLeaveTable").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
            });
        });
    </script>
@endpush

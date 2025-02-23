@extends('layouts.main')

@section('container')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Data Cuti Pegawai</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Data Cuti Pegawai</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <section class="col-lg-12 connectedSortable">
                        @if (Auth::user()->jobTitle->job_title_role != 'Admin')
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Sisa Kuota Cuti</h5>
                            </div>
                            <div class="card-body">
                                @if ($quotaMessage)
                                    <div class="alert alert-warning">
                                        {{ $quotaMessage }}
                                    </div>
                                @else
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Tahun</th>
                                            <th>Kuota Awal</th>
                                            <th>Kuota Digunakan</th>
                                            <th>Sisa Kuota</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ now()->year - 2 }}</td>
                                            <td>12 hari</td>
                                            <td>{{ $usedN2 }} hari</td>
                                            <td>
                                                @if ($remainingN2 === 0)
                                                    <span class="badge bg-danger">Tidak Berlaku</span>
                                                @else
                                                    {{ $remainingN2 }} hari
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>{{ now()->year - 1 }}</td>
                                            <td>12 hari</td>
                                            <td>{{ $usedN1 }} hari</td>
                                            <td>{{ $remainingN1 }} hari</td>
                                        </tr>
                                        <tr>
                                            <td>{{ now()->year }}</td>
                                            <td>12 hari</td>
                                            <td>{{ $usedN0 }} hari</td>
                                            <td>{{ $remainingN0 }} hari</td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="3">Total Sisa Kuota (Maksimal 24 hari)</th>
                                            <th>{{ $totalQuotaRemaining }} hari</th>
                                        </tr>
                                    </tfoot>
                                </table>

                                @endif
                            </div>
                        </div>
                        @endif

                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Daftar Cuti Pegawai</h3>
                            </div>
                            <div class="card-body">
                                <table id="leaveTable" class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>NIP</th>
                                            <th>Nama</th>
                                            <th>Mulai Cuti</th>
                                            <th>Akhir Cuti</th>
                                            <th>Kategori Cuti</th>
                                            <th>Alamat selama Cuti</th>
                                            <th>Nomor Telpon selama Cuti</th>
                                            <th>Status</th>
                                            <th>Status Persetujuan oleh Kadis</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {{-- {{ dd($leaveHistories); }} --}}
                                        @forelse ($leaveHistories as $leave)
                                            @php
                                                $userPeriod = Carbon\Carbon::createFromFormat(
                                                    'd/m/Y',
                                                    $leave->user->user_work_period,
                                                );
                                                $eligibleYear = $userPeriod->year + 1;
                                                $currentYear = now()->year;
                                                // $isEligible = $eligibleYear <= $currentYear;
                                            @endphp

                                            {{-- @if ($isEligible) --}}
                                                <tr>
                                                    <td>{{ $leave->user->user_nip ?? 'N/A' }}</td>
                                                    <td>{{ $leave->user->user_first_name ?? '' }}
                                                        {{ $leave->user->user_last_name ?? '' }}</td>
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
                                            {{-- @endif --}}
                                        @empty
                                            <tr>
                                                <td colspan="10" class="text-center">Tidak ada data cuti</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>NIP</th>
                                            <th>Nama</th>
                                            <th>Mulai Cuti</th>
                                            <th>Akhir Cuti</th>
                                            <th>Kategori Cuti</th>
                                            <th>Alamat selama Cuti</th>
                                            <th>Nomor Telpon selama Cuti</th>
                                            <th>Status</th>
                                            <th>Status Persetujuan oleh Kadis</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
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
            $("#leaveTable").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "colvis"]
            }).buttons().container().appendTo('#leaveTable_wrapper .col-md-6:eq(0)');
        });
    </script>

    {{-- <script>
        async function fetchLeaveHistoryData() {
            const showEmployeeLeaveBaseUrl = "{{ route('leave.edit', ['leaveId' => ':leaveId']) }}";

            try {
                const response = await axios.get('{{ route('api.leave-history') }}', {
                    headers: {
                        'Authorization': `Bearer ${sessionStorage.getItem('auth_token')}`
                    }
                });

                // Access the table defined globally
                const table = $("#leaveTable").DataTable();

                table.clear();

                response.data.data.forEach(leave => {
                    const showLeaveEmployeeUrl = showEmployeeLeaveBaseUrl.replace(':leaveId', leave.leave_history_id);

                    // ${'#'}
                    table.row.add([
                        leave.user.user_nip || 'N/A',
                        `${leave.user.user_first_name} ${leave.user.user_last_name}`,
                        leave.leave_history_from || 'N/A',
                        leave.leave_history_to || 'N/A',
                        leave.leave_history_type || 'N/A',
                        leave.leave_history_status || 'N/A',
                        `
                        <a href="${showLeaveEmployeeUrl}" class ="btn btn-primary btn-block">
                        <i class = "fa fa-bell">
                        </i> Lihat Detail
                        </a>
                        `,
                        `
                                            `
                    ]).draw();
                });

            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Failed to fetch employee data!',
                });

                console.error('Failed to fetch employees:', error.response?.data?.message || error.message);
            }
        }

        document.addEventListener("DOMContentLoaded", function() {
            // Initialize DataTable
            const table = $("#leaveTable").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
            });

            // Fetch employees on page load
            fetchLeaveHistoryData();
        });
    </script> --}}
@endpush

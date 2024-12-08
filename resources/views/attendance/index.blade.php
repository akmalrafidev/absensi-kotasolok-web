@extends('layouts.main')

@section('container')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Data Presensi Pegawai</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Data Pegawai Pegawai</li>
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
                                <h3 class="card-title">DataTable with default features</h3>
                            </div>
                            <div class="card-body">
                                <div class="col-sm-2">
                                </div>
                                <table id="attendanceTable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>NIP</th>
                                            <th>Nama</th>
                                            <th>Jam Masuk</th>
                                            <th>Jam Keluar</th>
                                            <th>Status Jam Masuk</th>
                                            <th>Status Jam Keluar</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Rows will be populated dynamically -->
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>NIP</th>
                                            <th>Nama</th>
                                            <th>Jam Masuk</th>
                                            <th>Jam Keluar</th>
                                            <th>Status Jam Masuk</th>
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
        async function fetchAttendanceData() {
            const updateUserBaseUrl = "{{ route('employee.edit', ['userId' => ':userId']) }}";
            const showEmployeeBaseUrl = "{{ route('employee.show', ['userId' => ':userId']) }}";
            const deleteUserBaseUrl = "{{ route('api.delete.user', ['userId' => ':userId']) }}";

            try {
                const response = await axios.get('{{ route('api.attendance-history') }}', {
                    headers: {
                        'Authorization': `Bearer ${sessionStorage.getItem('auth_token')}`
                    }
                });

                // Access the table defined globally
                const table = $("#attendanceTable").DataTable();

                table.clear();

                response.data.data.forEach(attendance => {
                    // const updateUrl = updateUserBaseUrl.replace(':userId', employee.user_id);
                    // const deleteUrl = deleteUserBaseUrl.replace(':userId', employee.user_id);
                    // const showEmployeeUrl = showEmployeeBaseUrl.replace(':userId', employee.user_id);

                    // ${'#'}
                    table.row.add([
                        attendance.user.user_nip || 'N/A',
                        `<a href="#">${attendance.user.user_first_name} ${attendance.user.user_last_name}</a>`,
                        attendance.attendance_entry_time || 'N/A',
                        attendance.attendance_exit_time || 'N/A',
                        attendance.attendance_entry_status || 'N/A',
                        attendance.attendance_exit_status || 'N/A',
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
            const table = $("#attendanceTable").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
            });

            // Fetch employees on page load
            fetchAttendanceData();
        });
    </script>
@endpush

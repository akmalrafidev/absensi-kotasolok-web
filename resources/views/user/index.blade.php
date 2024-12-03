@extends('layouts.main')

@section('container')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Data Pegawai</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Data Pegawai</li>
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
                                    <a href="{{ route('employee.create') }}" class="btn btn-block btn-primary"> + Tambah
                                        Pegawai</a>
                                </div>
                                <table id="employeeTable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>NIP</th>
                                            <th>Nama</th>
                                            <th>Bidang Unit</th>
                                            <th>Jabatan</th>
                                            <th>Periode Aktif</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Rows will be populated dynamically -->
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>NIP</th>
                                            <th>Nama</th>
                                            <th>Bidang Unit</th>
                                            <th>Jabatan</th>
                                            <th>Periode Aktif</th>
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
        $(document).ready(function() {
            // Initialize DataTable
            const table = $("#employeeTable").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
            });

            // Fetch data from API and populate the table
            function fetchEmployees() {

                const updateUserBaseUrl = "{{ route('employee.edit', ['userId' => ':userId']) }}";
                const deleteUserBaseUrl = "{{ route('api.delete.user', ['userId' => ':userId']) }}";

                $.ajax({
                    url: '{{ route('api.index.user') }}', // Replace with your actual API endpoint
                    method: 'GET',
                    headers: {
                        'Authorization': `Bearer ${sessionStorage.getItem('auth_token')}` // Include token if required
                    },
                    success: function(response) {
                        // Clear existing data
                        table.clear();

                        // Iterate through the employee data and add rows to the table
                        console.log('response', response)
                        response.data.forEach(employee => {
                            // Replace ':id' in the base URLs with the actual user ID
                            const updateUrl = updateUserBaseUrl.replace(':userId', employee
                                .user_id);
                            const deleteUrl = deleteUserBaseUrl.replace(':userId', employee
                                .user_id);

                            table.row.add([
                                employee.user_nip || 'N/A',
                                `${employee.user_first_name} ${employee.user_last_name}`,
                                employee.user_work_unit || 'N/A',
                                employee.user_job_titles || 'N/A',
                                employee.user_work_period || 'N/A',
                                `<a href="${updateUrl}" class="btn btn-primary btn-block"><i class="fas fa-edit"></i></a>
         <a href="${deleteUrl}" class="btn btn-danger btn-block"><i class="fas fa-trash"></i></a>`
                            ]).draw();
                        });

                    },
                    error: function(xhr) {
                        // Example for error handling
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Failed to fetch employee data!',
                        });

                        console.error('Failed to fetch employees:', xhr.responseJSON?.message ||
                            'Unknown error');
                    }
                });
            }

            // Fetch employees on page load
            fetchEmployees();
        });
    </script>
@endpush

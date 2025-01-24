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
                                        @forelse ($employees as $employee)
                                            <tr>
                                                <td>{{ $employee->user_nip ?? 'N/A' }}</td>
                                                <td>{{ $employee->user_first_name }} {{ $employee->user_last_name }}</td>
                                                <td>{{ $employee->workUnits->work_unit_name ?? 'N/A' }}</td>
                                                <td>{{ $employee->jobTitle->job_title_name ?? 'N/A' }}</td>
                                                <td>{{ $employee->user_work_period ?? 'N/A' }}</td>
                                                <td>
                                                    <a href="{{ route('employee.edit', ['userId' => $employee->user_id]) }}"
                                                       class="btn btn-primary btn-sm">
                                                        <i class="fa fa-edit"></i> Edit
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center">No employee data available</td>
                                            </tr>
                                        @endforelse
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
        async function fetchEmployees() {
            const updateUserBaseUrl = "{{ route('employee.edit', ['userId' => ':userId']) }}";
            const showEmployeeBaseUrl = "{{ route('employee.show', ['userId' => ':userId']) }}";
            const deleteUserBaseUrl = "{{ route('api.delete.user', ['userId' => ':userId']) }}";

            try {
                const response = await axios.get('{{ route('api.index.user') }}', {
                    headers: {
                        'Authorization': `Bearer ${sessionStorage.getItem('auth_token')}`
                    }
                });

                // Access the table defined globally
                const table = $("#employeeTable").DataTable();

                table.clear();

                response.data.data.forEach(employee => {
                    const updateUrl = updateUserBaseUrl.replace(':userId', employee.user_id);
                    const deleteUrl = deleteUserBaseUrl.replace(':userId', employee.user_id);
                    const showEmployeeUrl = showEmployeeBaseUrl.replace(':userId', employee.user_id);

                    table.row.add([
                        employee.user_nip || 'N/A',
                        `<a href="${showEmployeeUrl}">${employee.user_first_name} ${employee.user_last_name}</a>`,
                        employee.user_work_unit || 'N/A',
                        employee.user_job_titles || 'N/A',
                        employee.user_work_period || 'N/A',
                        `
                    <a href="${updateUrl}" class="btn btn-primary btn-sm" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <button class="btn btn-danger btn-sm" title="Delete" onclick="deleteEmployee('${deleteUrl}')">
                        <i class="fas fa-trash"></i>
                    </button>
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

        async function deleteEmployee(deleteUrl) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This action cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        await axios.delete(deleteUrl, {
                            headers: {
                                'Authorization': `Bearer ${sessionStorage.getItem('auth_token')}`
                            }
                        });

                        Swal.fire(
                            'Deleted!',
                            'The employee has been deleted.',
                            'success'
                        );

                        // Refresh the table after deletion
                        fetchEmployees();

                    } catch (error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Failed to delete employee!',
                        });

                        console.error('Failed to delete employee:', error.response?.data?.message || error
                            .message);
                    }
                }
            });
        }

        document.addEventListener("DOMContentLoaded", function() {
            // Initialize DataTable
            const table = $("#employeeTable").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
            });

            // Fetch employees on page load
            fetchEmployees();
        });
    </script>
@endpush

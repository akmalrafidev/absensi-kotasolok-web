@extends('layouts.main')

@section('container')
    <meta name="csrf-token" content="{{ csrf_token() }}">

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
                                <h3 class="card-title">Data Presensi</h3>
                            </div>
                            <div class="card-body">
                                <div class="col-sm-12">
                                    @if (session('success'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    @endif

                                </div>
                                <div class="col-sm-12">
                                    <!-- Alert if key roles are missing -->
                                    @if (!empty($missingRoles))
                                        <div class="alert alert-danger">
                                            <strong>Perhatian!</strong> Jabatan berikut belum diisi:
                                            <ul>
                                                @foreach ($missingRoles as $role)
                                                    <li>{{ $role }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-sm-2">
                                    @if (Auth::user()->jobTitle->job_title_role == 'Admin' ||
                                            Auth::user()->jobTitle->job_title_role == 'Head of Department' ||
                                            Auth::user()->jobTitle->job_title_role == 'Secretary' ||
                                            Auth::user()->jobTitle->job_title_role == 'Head of Sub Unit')
                                        <a href="{{ route('employee.create') }}" class="btn btn-block btn-primary mb-3"> +
                                            Tambah
                                            Pegawai</a>
                                    @endif
                                </div>
                                <table id="employeeTable" class="table table-bordered table-hover">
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
                                        @foreach ($employees as $employee)
                                            <tr id="employee-row-{{ $employee->user_id }}">
                                                <td>{{ $employee->user_nip }}</td>
                                                <td>
                                                    <a href="{{ route('employee.show', $employee->user_id) }}">
                                                        {{ $employee->user_first_name }} {{ $employee->user_last_name }}
                                                    </a>
                                                </td>
                                                <td>{{ $employee->workUnits->work_unit_name }}</td>
                                                <td>{{ $employee->jobTitle->job_title_name }}</td>
                                                <td>{{ $employee->workPeriod() }}</td>
                                                <td>

                                                    @if (Auth::user()->jobTitle->job_title_role == 'Head of Unit' || Auth::user()->jobTitle->job_title_role == 'Employee')
                                                        Tidak tersedia
                                                    @else
                                                        <a href="
                                                    {{ route('employee.edit', ['userId' => $employee->user_id]) }}
                                                    "
                                                            class="btn btn-primary btn-sm" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        @if ($employee->jobTitle->job_title_role == 'Admin' || $employee->jobTitle->job_title_role == 'Head of Department')
                                                        @else
                                                            <button class="btn btn-danger btn-sm" title="Delete"
                                                                onclick="confirmDelete({{ $employee->user_id }}, '{{ addslashes($employee->user_first_name) }}')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        @endif
                                                    @endif


                                                </td>
                                            </tr>
                                        @endforeach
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
        document.addEventListener("DOMContentLoaded", function() {
            $("#employeeTable").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "colvis"]
            }).buttons().container().appendTo('#employeeTable_wrapper .col-md-6:eq(0)');
        });

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'); // Ensure it's found


        function confirmDelete(userId, userName) {
            Swal.fire({
                title: 'Hapus data pegawai?',
                text: `Apakah Anda yakin ingin menghapus ${userName}? Data yang sudah terhapus tidak bisa dikembalikan!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Hapus Data Pegawai!',
                cancelButtonText: 'Batal',
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        const response = await axios.delete(`{{ url('employee/delete') }}/${userId}`, {
                            headers: {
                                'X-CSRF-TOKEN': csrfToken, // Add CSRF token
                            }
                        });

                        Swal.fire({
                            title: 'Data sudah dihapus!',
                            text: `${userName} sudah dihapus dari sistem.`,
                            icon: 'success',
                            timer: 5000,
                            showConfirmButton: false,
                        });

                        const row = document.getElementById(`employee-row-${userId}`);
                        if (row) row.remove();
                    } catch (error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: error.response?.data?.message || `Failed to delete ${userName}!`,
                        });

                        console.error('Failed to delete employee:', error.response?.data?.message || error
                            .message);
                    }
                }
            });
        }
    </script>
@endpush

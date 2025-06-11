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
                                    @if (Auth::user()->orgUnit->org_unit_name == 'Admin' ||
                                            Auth::user()->orgUnit->org_unit_name == 'Kepala Dinas' ||
                                            Auth::user()->orgUnit->org_unit_name == 'Sekretaris' ||
                                            Auth::user()->orgUnit->org_unit_name == 'Kasubag')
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
                                            <th>Bidang Unit dan Jabatan</th>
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
                                                <td>{{ $employee->orgUnit->org_unit_name }}</td>
                                                <td>
                                                    {{ $employee->workPeriod() }}</td>
                                                <td>

                                                    @if ($employee->orgUnit->role_level == 1)
                                                    {{-- || $employee->orgUnit->org_unit_name == 'Sekretaris' --}}
                                                        Tidak Tersedia
                                                    @else
                                                        <a href="
                                                    {{ route('employee.edit', ['userId' => $employee->user_id]) }}
                                                    "
                                                            class="btn btn-primary btn-sm" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <button class="btn btn-danger btn-sm" title="Delete"
                                                            onclick="confirmDelete({{ $employee->user_id }}, '{{ addslashes($employee->user_first_name) }}')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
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
                title: 'Nonaktifkan data pegawai?',
                text: `Apakah Anda yakin ingin nonaktifkan ${userName}? Data pegawai dapat dilihat pada halaman Pegawai Non-Aktif.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Non-aktifkan pegawai',
                cancelButtonText: 'Batal',
            }).then(async (result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Mohon tunggu sebentar.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    try {
                        const response = await axios.delete(`{{ url('employee/delete') }}/${userId}`, {
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                            }
                        });

                        Swal.fire({
                            title: 'Operasi berhasil!',
                            text: `${userName} sudah dinonaktifkan dari sistem.`,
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
                            text: error.response?.data?.message || `Gagal menghapus ${userName}!`,
                        });

                        console.error('Failed to delete employee:', error.response?.data?.message || error
                            .message);
                    }
                }
            });
        }
    </script>
@endpush

@extends('layouts.main')

@section('container')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Data Pegawai Non-Aktif</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Data Pegawai Non Aktif</li>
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
                                <h3 class="card-title">Data Pegawai Non-aktif</h3>
                            </div>
                            <div class="card-body">
                                <div class="col-sm-12">
                                    @if ($errors->any())
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <i class="fas fa-exclamation-triangle"></i>
                                            @foreach ($errors->all() as $error)
                                                <p>{{ $error }}</p>
                                            @endforeach
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    @endif

                                    @if (session('error'))
                                        <div class="alert alert-danger">
                                            {{ session('error') }}
                                        </div>
                                    @endif


                                    @if (session('success'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                                <table class="table table-bordered" id="nonActiveTable">
                                    <thead>
                                        <tr>
                                            <th>NIP</th>
                                            <th>Nama</th>
                                            <th>Email</th>
                                            <th>Jabatan</th>
                                            <th>Tanggal Aktif</th>
                                            <th>Tanggal Non-aktif</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($employees->isEmpty())
                                            <tr>
                                                <td colspan="7" class="text-center">Data pegawai tidak tesedia</td>
                                            </tr>
                                        @else
                                            @foreach ($employees as $employee)
                                                <tr>
                                                    <td>{{ $employee->user_nip }}</td>
                                                    <td>{{ $employee->user_first_name }} {{ $employee->user_last_name }}
                                                    </td>
                                                    <td>{{ $employee->email }}</td>
                                                    <td>
                                                        @if ($employee->orgUnitAssignments && $employee->orgUnitAssignments->isNotEmpty())
                                                            {{ $employee->orgUnitAssignments->last()->orgUnit->org_unit_name ?? '-' }}
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                    <td>
                                                        {{ $employee->orgUnitAssignments->last()->getFormattedDate('assigned_at') }}
                                                    </td>
                                                    <td>

                                                        {{ $employee->orgUnitAssignments->last()->getFormattedDate('unassigned_at') ?? '-' }}
                                                    </td>

                                                    {{-- <td>{{ $employee->jobTitle->job_title_role ?? '-' }}</td> --}}
                                                    <td>
                                                        @if ($employee->deleted_at)
                                                            {{-- || $employee->orgUnitAssignments->where('is_active', false)->isNotEmpty() --}}
                                                            <form
                                                                action="{{ route('employee.restore', $employee->user_id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button type="submit" class="btn btn-success btn-sm">
                                                                    <i class="fas fa-undo"></i> Pulihkan
                                                                </button>
                                                            </form>
                                                        @else
                                                            <button class="btn btn-secondary btn-sm" disabled>
                                                                <i class="fas fa-undo"></i> Pegawai Masih Aktif
                                                            </button>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>NIP</th>
                                            <th>Nama</th>
                                            <th>Email</th>
                                            <th>Jabatan</th>
                                            <th>Tanggal Aktif</th>
                                            <th>Tanggal Non-aktif</th>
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
            $("#nonActiveTable").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "colvis"]
            }).buttons().container().appendTo('#employeeTable_wrapper .col-md-6:eq(0)');
        });
    </script>
@endpush

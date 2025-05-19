@extends('layouts.main')

@section('container')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Data Jabatan</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Data Jabatan</li>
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

                                <div class="col-sm-12">
                                    @if (session('success'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    @endif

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
                                </div>
                                <div class="col-sm-2">
                                    <a href="{{ route('orgUnit.create') }}" class="btn btn-block btn-primary"> + Tambah
                                        Jabatan</a>
                                </div>
                                <table id="orgunittable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Nama Jabatan</th>
                                            <th>Kantor</th>
                                            <th>Bagian dari Inti</th>
                                            <th>Parent Unit</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($orgUnits as $orgUnit)
                                            <tr>
                                                <td>{{ $orgUnit->org_unit_name }}</td>
                                                <td> {{ $orgUnit->offices->office_name }}</td>
                                                <td>
                                                    @if ($orgUnit->is_head_role == true)
                                                        <span class="badge badge-primary">Ya</span>
                                                    @else
                                                        <span class="badge badge-secondary">Tidak</span>
                                                    @endif
                                                </td>
                                                <td> {{ $orgUnit->parent->org_unit_name ?? 'Tidak ada data' }}</td>

                                                <td>
                                                    <a href="{{ route('orgUnit.edit', ['orgUnitId' => $orgUnit->org_unit_id]) }}"
                                                        class="btn btn-primary btn-block">
                                                        <i class="fa fa-bell"></i> Lihat Detail
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>Nama Jabatan</th>
                                            <th>Kantor</th>
                                            <th>Bagian dari Inti</th>
                                            <th>Parent Unit</th>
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
            // Initialize DataTable
            const table = $("#orgunittable").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
            });
        });
    </script>
@endpush

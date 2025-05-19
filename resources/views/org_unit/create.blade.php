@extends('layouts.main')

@section('container')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Tambah Data Jabatan</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Tambah Data Jabatan</li>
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
                                <h3 class="card-title">Tambah Data Jabatan</h3>
                                <p>Masukkan data Jabatan baru</p>
                            </div>
                            <div class="card-body">
                                <!-- form start -->
                                <div class="card-body">
                                    <div class="col-sm-12">
                                        @if ($errors->any())
                                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                                <i class="fas fa-exclamation-triangle"></i>
                                                @foreach ($errors->all() as $error)
                                                    <p>{{ $error }}</p>
                                                @endforeach
                                                <button type="button" class="close" data-dismiss="alert"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-sm-12">
                                        <form id="edit_org_unit_form" method="POST" action="{{ route('orgUnit.store') }}">
                                            @csrf

                                            <div class="form-group">
                                                <label for="office">Kantor</label>
                                                <select name="office_id" id="office_id" class="form-control">
                                                    <option selected disabled></option>
                                                    @foreach ($offices as $office)
                                                        <option value="{{ $office->office_id }}">
                                                            {{ $office->office_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label for="org_unit_name">Nama Jabatan</label>
                                                <input type="text" name="org_unit_name" class="form-control"
                                                    value="{{ old('org_unit_name') }}" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="parent_id">Unit Induk</label>
                                                <select name="parent_id" class="form-control">
                                                    <option value="">-- Tidak Ada --</option>
                                                    @foreach ($orgUnits->where('is_head_role', true)->where('role_level', '!=', 1) as $unit)
<option value="{{ $unit->org_unit_id }}" >
                                                                {{ $unit->org_unit_name }}
                                                            </option>
@endforeach
                                                    </select>
                                                </div>


                                    <div class="form-group">
                                        <label for="is_head_role">
                                            <input type="checkbox" name="is_head_role" id="is_head_role" value="1">
                                            Merupakan Jabatan Kepala?
                                        </label>
                                    </div>

                                    <div class="form-group">
                                        <label for="role_level">Tingkat Jabatan</label>
                                        <input type="number" name="role_level" id="role_level" class="form-control" min="1" max="9999" value="{{ old('role_level') }}" required>
                                    </div>
                                    <!-- /.card-body -->

                                    <div class="card-footer">
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
                                                                            <!-- Bootstrap 4 -->
                                                                            <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
                                                                            <!-- InputMask -->
                                                                            <script src="{{ asset('plugins/moment/moment.min.js') }}"></script>
                                                                            <script src="{{ asset('plugins/inputmask/jquery.inputmask.min.js') }}"></script>
                                                                            <!-- Tempusdominus Bootstrap 4 -->
                                                                            <script src="{{ asset('plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
                                                                            <script>
                                                                                $(document).ready(function() {
                                                                                    $('#is_head_role').change(function() {
                                                                                        if ($(this).is(':checked')) {
                                                                                            $('#role_level').attr('min', 2);
                                                                                            $('#role_level').attr('max', 6);
                                                                                            const current = parseInt($('#role_level').val());
                                                                                            if (current < 2 || current > 6 || isNaN(current)) {
                                                                                                $('#role_level').val(2);
                                                                                            }
                                                                                        } else {
                                                                                            $('#role_level').val(7);
                                                                                            $('#role_level').attr('min', 7);
                                                                                            $('#role_level').attr('max', 9999);
                                                                                        }
                                                                                    });

                                                                                    // Trigger on page load to handle old value
                                                                                    $('#is_head_role').trigger('change');
                                                                                });
                                                                            </script>
@endpush)

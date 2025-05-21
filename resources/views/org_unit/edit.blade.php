@extends('layouts.main')

@section('container')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Edit Data Jabatan</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Edit Data Jabatan</li>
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
                                <h3 class="card-title">Silahkan isi form untuk mengubah data jabatan.</h3>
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
                                </div>

                                <form id="edit_org_unit_form" method="POST"
                                    action="{{ route('orgUnit.update', $orgUnit->org_unit_id) }}">
                                    @csrf
                                    @method('PUT')


                                    <div class="form-group">
                                        <label for="org_unit_name">Nama Jabatan</label>
                                        <input type="text" name="org_unit_name" class="form-control"
                                            value="{{ old('org_unit_name', $orgUnit->org_unit_name) }}" required>
                                    </div>



                                    {{-- <div class="form-group">
                                        <label for="role_level">Tingkat Jabatan</label>
                                        <input type="number" name="role_level" id="role_level" class="form-control" min="1" max="9999" value="{{ old('role_level', $orgUnit->role_level) }}" required>
                                    </div> --}}
                                    @if ($orgUnit->role_level < 7)
                                        <div class="form-group">
                                            <label for="parent_id">Unit Induk</label>
                                            <select name="parent_id" class="form-control">
                                                <option value="">-- Tidak Ada --</option>
                                                @foreach ($orgUnits->where('is_head_role', true)->where('role_level', '!=', 1) as $unit)
<option value="{{ $unit->org_unit_id }}" {{ $unit->org_unit_id == $orgUnit->parent_id ? 'selected' : '' }}>
                                                    {{ $unit->org_unit_name }}
                                                </option>
@endforeach
                                        </select>
                                    </div>


<div class="form-group">
                                        <label for="is_head_role">
                                            <input type="checkbox" name="is_head_role" id="is_head_role" value="1" {{ $orgUnit->is_head_role ? 'checked' : '' }}>
                                            Merupakan Jabatan Kepala?
                                        </label>
                                    </div>
@endif

                                    <div class="form-group" id="user-assignment-section" style="display: none;">
                                        <label for="user_updates">Pindahkan Pegawai ke Jabatan Ini</label>
                                        <select name="user_updates[]" class="form-control" multiple>
                                            @foreach ($relatedUsers as $user)
<option value="{{ $user->user_id }}">
                                                    {{ $user->name }} (Unit: {{ $user->orgUnit->org_unit_name ?? 'N/A' }})
                                                </option>
@endforeach
                                        </select>
                                        <small class="form-text text-muted">Hanya pegawai biasa (role_level > 6) yang bisa dipindahkan.</small>
                                    </div>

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
    <!-- jQuery -->
                                <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
                                <!-- Bootstrap 4 -->
                                <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
                                <!-- InputMask -->
                                <script src="{{ asset('plugins/moment/moment.min.js') }}"></script>
                                <script src="{{ asset('plugins/inputmask/jquery.inputmask.min.js') }}"></script>
                                <!-- Tempusdominus Bootstrap 4 -->
                                <script src="{{ asset('plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>


                                <script>
                                    function toggleUserAssignment() {
                                        const roleLevel = parseInt(document.getElementById('role_level').value);
                                        const isHead = document.getElementById('is_head_role').checked;
                                        const section = document.getElementById('user-assignment-section');

                                        if (isHead && roleLevel <= 6) {
                                            section.style.display = 'block';
                                        } else {
                                            section.style.display = 'none';
                                        }
                                    }

                                    document.getElementById('role_level').addEventListener('input', toggleUserAssignment);
                                    document.getElementById('is_head_role').addEventListener('change', toggleUserAssignment);

                                    // Trigger on load
                                    window.addEventListener('DOMContentLoaded', toggleUserAssignment);
                                </script>
@endpush)

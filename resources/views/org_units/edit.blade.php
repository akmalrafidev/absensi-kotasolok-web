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
                                <form id="edit_org_unit_form" action="{{ route('orgUnit.update', $orgUnit->org_unit_id) }}"
                                    method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="form-group">
                                        <label for="org_unit_name">Nama Unit</label>
                                        <input type="text" name="org_unit_name" class="form-control"
                                            value="{{ old('org_unit_name', $orgUnit->org_unit_name) }}" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="parent_id">Parent Unit</label>
                                        <select name="parent_id" class="form-control">
                                            <option value="">-- Tidak Ada --</option>
                                            @foreach ($orgUnits as $parent)
                                                <option value="{{ $parent->id }}"
                                                    {{ $orgUnit->parent_id == $parent->id ? 'selected' : '' }}>
                                                    {{ $parent->org_unit_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label for="role_level">Level Jabatan</label>
                                        <input type="number" name="role_level" class="form-control"
                                            value="{{ old('role_level', $orgUnit->role_level) }}" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="is_head_role">Merupakan Jabatan Kepala?</label>
                                        <select name="is_head_role" class="form-control">
                                            <option value="0" {{ !$orgUnit->is_head_role ? 'selected' : '' }}>Tidak
                                            </option>
                                            <option value="1" {{ $orgUnit->is_head_role ? 'selected' : '' }}>Ya
                                            </option>
                                        </select>
                                    </div>

                                    @if (!empty($relatedUsers) && count($relatedUsers))
                                        <div class="form-group">
                                            <label for="user_updates">Pindahkan Pegawai ke Unit Baru (jika parent
                                                diubah):</label>
                                            <select name="user_updates[]" class="form-control" multiple>
                                                @foreach ($relatedUsers as $user)
                                                    <option value="{{ $user->id }}">{{ $user->name }}
                                                        ({{ $user->email }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            <small class="form-text text-muted">Tahan Ctrl / Command untuk memilih lebih
                                                dari satu pegawai.</small>
                                        </div>
                                    @endif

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
    <script></script>
@endpush

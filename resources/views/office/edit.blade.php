@extends('layouts.main')

@section('container')
    {{-- <meta name="csrf-token" content="{{ csrf_token() }}"> --}}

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
                                <h3 class="card-title">Data Kantor</h3>
                            </div>
                            <div class="card-body">
                                <div class="col-sm-12">

                                    @if ($errors->any() || session('error'))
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

                                    @if (session('success'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    @endif

                                </div>
                                <form action="{{ route('office.update', $office->office_id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="form-group">
                                        <label for="office_name">Nama Kantor</label>
                                        <input type="text" name="office_name" class="form-control"
                                            value="{{ old('office_name', $office->office_name) }}" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="office_address">Alamat Kantor</label>
                                        <textarea name="office_address" class="form-control" rows="3" required>{{ old('office_address', $office->office_address) }}</textarea>
                                    </div>

                                    <div class="form-group">
                                        <label for="office_lat">Latitude</label>
                                        <input type="text" name="office_lat" class="form-control"
                                            value="{{ old('office_lat', $office->office_lat) }}" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="office_long">Longitude</label>
                                        <input type="text" name="office_long" class="form-control"
                                            value="{{ old('office_long', $office->office_long) }}" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="office_geofence_radius">Radius Geolokasi (meter)</label>
                                        <input type="number" name="office_geofence_radius" class="form-control"
                                            value="{{ old('office_geofence_radius', $office->office_geofence_radius) }}"
                                            required>
                                    </div>

                                    <button type="submit" class="btn btn-success">Perbarui</button>
                                    <a href="{{ route('office.index') }}" class="btn btn-secondary">Batal</a>
                                </form>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </section>
    </div>
@endsection

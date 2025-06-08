@extends('layouts.main')

@section('container')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Tambah Data Presensi</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Tambah Data Presensi</li>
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
                                <h3 class="card-title">Tambah Data Presensi Baru</h3>
                                <br>
                                <p>Masukkan data presensi baru</p>
                            </div>
                            <div class="card-body">
                                {{-- Success Message Display --}}
                                <div class="col-sm-12">
                                    @if (session('success'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            {{ session('success') }}
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    @endif

                                    {{-- Custom Error Message with Link Display --}}
                                    @if (session('error'))
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <i class="fas fa-exclamation-triangle"></i>
                                            <p>{{ session('error') }}
                                                @if (session('existing_data_link'))
                                                    <a href="{{ session('existing_data_link') }}" class="alert-link">Lihat data yang sudah ada di sini.</a>
                                                @endif
                                            </p>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    @endif

                                    {{-- Validation Errors Display --}}
                                    @if ($errors->any())
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <i class="fas fa-exclamation-triangle"></i>
                                            <h5>Terjadi Kesalahan Validasi:</h5>
                                            <ul>
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    @endif
                                </div>

                                <form action="{{ route('attendance.manual.store') }}" method="POST">
                                    @csrf {{-- CSRF token for security --}}

                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="user_id" class="form-label">Pilih Pegawai:</label>
                                            <select class="form-control @error('user_id') is-invalid @enderror" id="user_id" name="user_id" required>
                                                <option value="">-- Pilih Pegawai --</option>
                                                @foreach ($users as $user)
                                                    <option value="{{ $user->user_id }}" {{ old('user_id') == $user->user_id ? 'selected' : '' }}>
                                                        {{ $user->user_first_name }} {{ $user->user_last_name }} (NIP: {{ $user->user_nip }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('user_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="attendance_date" class="form-label">Tanggal Presensi:</label>
                                            {{-- Max attribute added to disable future dates --}}
                                            <input type="date" class="form-control @error('attendance_date') is-invalid @enderror" id="attendance_date" name="attendance_date" value="{{ old('attendance_date', Carbon\Carbon::now()->format('Y-m-d')) }}" max="{{ Carbon\Carbon::now()->format('Y-m-d') }}" required>
                                            @error('attendance_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="attendance_entry_status" class="form-label">Status Jam Masuk:</label>
                                            <select class="form-control @error('attendance_entry_status') is-invalid @enderror" id="attendance_entry_status" name="attendance_entry_status" required>
                                                <option value="">-- Pilih Status --</option>
                                                @foreach ($entryStatuses as $key => $value)
                                                    <option value="{{ $key }}" {{ old('attendance_entry_status') == $key ? 'selected' : '' }}>
                                                        {{ $value }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('attendance_entry_status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="attendance_entry_description" class="form-label">Keterangan Jam Masuk (Opsional):</label>
                                            <textarea class="form-control @error('attendance_entry_description') is-invalid @enderror" id="attendance_entry_description" name="attendance_entry_description" rows="3">{{ old('attendance_entry_description') }}</textarea>
                                            @error('attendance_entry_description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <!-- /.card-body -->

                                    <div class="card-footer">
                                        <button type="submit" class="btn btn-primary" id="submit-button">Tambah Presensi</button>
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

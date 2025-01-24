@extends('layouts.main')

@section('container')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Profil Saya</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Profil Saya</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Detail Profil</h3>
                    </div>
                    <div class="card-body">
                        <p><strong>Nama:</strong> {{ $user->user_first_name }} {{ $user->user_last_name }}</p>
                        <p><strong>NIP:</strong> {{ $user->user_nip }}</p>
                        <p><strong>Bidang Unit:</strong> {{ $user->workUnits->work_unit_name ?? 'N/A' }}</p>
                        <p><strong>Jabatan:</strong> {{ $user->jobTitle->job_title_name ?? 'N/A' }}</p>
                        <p><strong>Periode Aktif:</strong> {{ $user->user_work_period ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

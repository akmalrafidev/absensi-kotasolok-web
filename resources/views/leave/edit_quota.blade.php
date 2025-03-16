@extends('layouts.main')

@section('container')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Atur Kuota Cuti - {{ $user->user_first_name }} {{ $user->user_last_name }}</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Atur Kuota Cuti</li>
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
                                <h3 class="card-title">Atur Kuota Cuti Pegawai</h3>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="{{ route('leave.quota.update', $user->user_id) }}" onsubmit="return validateLeaveQuota()">
                                    @csrf
                                    @method('PUT')

                                    <div class="form-group">
                                        <label>NIP</label>
                                        <input type="text" class="form-control" value="{{ $user->user_nip }}" readonly>
                                    </div>

                                    <div class="form-group">
                                        <label>Periode Kerja</label>
                                        <input type="text" class="form-control" value="{{ $user->workPeriod() }}" readonly>
                                    </div>

                                    <div class="form-group">
                                        <label>Kuota Cuti Tahun Ini</label>
                                        <input type="number" id="leave0" name="user_n0_leave_quota" class="form-control" value="{{ $user->user_n0_leave_quota }}" min="0" max="24">
                                    </div>

                                    <div class="form-group">
                                        <label>Kuota Cuti Tahun Lalu</label>
                                        <input type="number" id="leave1" name="user_n1_leave_quota" class="form-control" value="{{ $user->user_n1_leave_quota }}" min="0" max="24">
                                    </div>

                                    <div class="form-group">
                                        <label>Kuota Cuti 2 Tahun Lalu</label>
                                        <input type="number" id="leave2" name="user_n2_leave_quota" class="form-control" value="{{ $user->user_n2_leave_quota }}" min="0" max="24">
                                    </div>

                                    <button type="submit" id="submit-btn" class="btn btn-success">Simpan</button>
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
    <script>
        function validateLeaveQuota() {
            let total = parseInt(document.getElementById("leave0").value) +
                        parseInt(document.getElementById("leave1").value) +
                        parseInt(document.getElementById("leave2").value);

            if (total > 24) {
                alert("Total kuota cuti tidak boleh lebih dari 24 hari!");
                return false;
            }
            return true;
        }
    </script>
@endpush

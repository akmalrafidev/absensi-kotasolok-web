@extends('layouts.main')

@section('container')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Data Presensi Pegawai</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Kalender Presensi</li>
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
                                <h3 class="card-title">Presensi Pegawai - {{ request('date') }}</h3>
                            </div>
                            <div class="card-body">
                                <!-- ✅ Error/Success Messages -->
                                @if (session('success'))
                                    <div class="alert alert-success">{{ session('success') }}</div>
                                @elseif(session('error'))
                                    <div class="alert alert-danger">{{ session('error') }}</div>
                                @endif

                                <form method="POST" action="{{ route('attendance.update') }}" id="attendanceForm">
                                    @csrf
                                    <input type="hidden" name="selected_date" value="{{ request('date') }}">

                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>NIP</th>
                                                <th>Nama Lengkap</th>
                                                <th>Jabatan</th>
                                                <th>Unit Kerja</th>
                                                <th>Status Presensi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($employees as $employee)
                                                @php
                                                    $attendance = optional($employee->attendance);
                                                    $currentStatus = $attendance->attendance_entry_status ?? null;
                                                @endphp
                                                <tr>
                                                    <td>{{ $employee->user_nip }}</td>
                                                    <td>{{ $employee->user_first_name }} {{ $employee->user_last_name }}
                                                    </td>
                                                    <td>{{ $employee->jobTitle->job_title_name }}</td>
                                                    <td>{{ $employee->workUnits->work_unit_name }}</td>

                                                    <!-- ✅ Show Dropdown for Secretary & Kasubag -->
                                                    @if (in_array($user->jobTitle->job_title_role, ['Secretary', 'Head of Sub Unit']))
                                                        <td>
                                                            <select name="attendance[{{ $employee->user_id }}]"
                                                                class="form-control attendance-dropdown">
                                                                <option value="" disabled
                                                                    {{ is_null($currentStatus) ? 'selected' : '' }}>
                                                                    Pilih Status Presensi
                                                                </option>
                                                                @foreach (App\Models\Attendance::statusOptions() as $key => $label)
                                                                    <option value="{{ $key }}"
                                                                        {{ $currentStatus == $key ? 'selected' : '' }}>
                                                                        {{ $label }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </td>

                                                        <!-- ✅ Show Attendance Status as Text for Admins & Heads of Units -->
                                                    @elseif (in_array($user->jobTitle->job_title_role, ['Admin', 'Head of Unit']))
                                                        <td>
                                                            <span
                                                                class="badge
                                                                @if ($currentStatus === 'On Time') badge-success
                                                                @elseif($currentStatus === 'Late') badge-warning
                                                                @elseif($currentStatus === 'On Hold') badge-info
                                                                @elseif($currentStatus === 'Invalid') badge-danger
                                                                @elseif($currentStatus === 'Leave') badge-secondary
                                                                @else badge-light @endif">
                                                                {{ $currentStatus ? App\Models\Attendance::statusOptions()[$currentStatus] : 'Belum Hadir' }}
                                                            </span>
                                                        </td>
                                                    @endif
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                    <!-- ✅ Show Submit Button Only for Secretary & Kasubag -->
                                    @if (in_array($user->jobTitle->job_title_role, ['Secretary', 'Head of Sub Unit']))
                                        <button type="submit" class="btn btn-success mt-3">Simpan Perubahan</button>
                                    @endif
                                </form>

                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </section>
    </div>

    @push('scripts')
        <script>
            // ✅ Prevent closing tab if form is not submitted
            let isFormChanged = false;
            document.querySelectorAll('.attendance-dropdown').forEach(item => {
                item.addEventListener('change', () => {
                    isFormChanged = true;
                });
            });

            window.addEventListener('beforeunload', function(e) {
                if (isFormChanged) {
                    e.preventDefault();
                    e.returnValue = 'Anda memiliki perubahan yang belum disimpan!';
                }
            });
        </script>
    @endpush
@endsection

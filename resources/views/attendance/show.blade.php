@extends('layouts.main')

@section('container')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Detail Data Presensi Pegawai</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Detail Data Presensi Pegawai</li>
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
                                <h3 class="card-title">Data Detail Presensi dari <span
                                        style="font-weight: bold">{{ $attendanceData->user->user_first_name }}
                                        {{ $attendanceData->user->user_last_name }}</span></h3>
                            </div>
                            <div class="card-body">
                                <dl class="row">
                                    <dt class="col-sm-4">Nomor Identitas Pegawai</dt>
                                    <dd class="col-sm-8">{{ $attendanceData->user->user_nip }}</dd>
                                    <dt class="col-sm-4">Nama Lengkap</dt>
                                    <dd class="col-sm-8">{{ $attendanceData->user->user_first_name }}
                                        {{ $attendanceData->user->user_last_name }}</dd>
                                    <dt class="col-sm-4">Unit Kerja</dt>
                                    <dd class="col-sm-8">{{ $attendanceData->user->workUnits->work_unit_name }}
                                    <dt class="col-sm-4">Bagian</dt>
                                    <dd class="col-sm-8">{{ $attendanceData->user->jobTitle->job_title_name }}
                                    <dt class="col-sm-4">Jam Masuk</dt>
                                    <dd class="col-sm-8">
                                        {{ $attendanceData->formatToHour($attendanceData->attendance_entry_time) }}
                                    <dt class="col-sm-4">Status Masuk</dt>
                                    <dd class="col-sm-8">
                                        {{ $attendanceData->attendance_entry_status }}
                                    <dt class="col-sm-4">Bukti Keterlambatan/Dinas di Luar Kantor</dt>
                                    <dd class="col-sm-8">
                                        @if ($attendanceData->attendance_file_evidence == null)
                                            Tidak ada file bukti
                                        @else
                                        <a target="_blank" href="{{ asset('storage/' . $attendanceData->attendance_file_evidence) }}">Lihat di sini</a>
                                        @endif
                                    </dd>
                                </dl>

                            <section class="mt-5"></section>
                            @if (Auth::user()->jobTitle->job_title_role == "Employee")
                            <hr>
                            <form method="POST" id="attendance_acceptance_form">
                                @csrf

                                <input type="hidden" name="attendance_id" value="{{ $attendanceData->attendance_id }}">

                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="kedinasan">Pilih Keputusan untuk Presensi</label>
                                        <select class="custom-select rounded-0" name="attendance_entry_status"
                                            id="attendance_entry_status">
                                            <option selected disabled>-- Pilih Keputusan --</option>
                                            <option value="On Time">Tepat Waktu</option>
                                            <option value="Late">Terlambat</option>
                                            <option value="Invalid">Invalid</option>
                                        </select>
                                    </div>
                                    <div class="card-footer">
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </div>
                            </form>
                            @endif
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
        document.getElementById('attendance_acceptance_form').addEventListener('submit', async (e) => {
            e.preventDefault(); // Prevent the default form submission behavior.

            const token = sessionStorage.getItem('auth_token');
            const formData = new FormData(e.target);

            // Retrieve the user_id from the form input
            const attendanceId = formData.get('attendance_id'); // Assumes an input with name="user_id"

            // Replace :leaveId in the URL with the actual user ID
            const updateEmployeeAttendanceBaseUrl = "{{ route('api.attendance-approval-with-interference', ['attendanceId' => ':attendanceId']) }}";
            const updateEmployeeAttendance = updateEmployeeAttendanceBaseUrl.replace(':attendanceId', attendanceId);

            try {
                // Send the PUT request to the updated URL
                const response = await axios.post(updateEmployeeAttendance, formData, {
                    headers: {
                        Authorization: 'Bearer ' + token,
                    },
                });

                Swal.fire({
                    title: 'Success!',
                    text: response.data.message,
                    icon: 'success',
                    confirmButtonText: 'Go to Dashboard',
                }).then(() => {
                    window.location.href = "/attendance/list";
                });

            } catch (error) {
                console.log('error', error);

                // Extract and format the error messages
                const errorMessages = error.response?.data?.errors?.map(err => err.message).join(
                    '\n') || 'An error occurred.';

                // Show the errors using SweetAlert
                Swal.fire({
                    title: 'Error!',
                    text: errorMessages, // Display the concatenated error messages
                    icon: 'error',
                    confirmButtonText: 'Try Again',
                });
            }

        });
    </script>
@endpush

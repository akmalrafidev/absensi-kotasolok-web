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
                            <div class="card-header bg-primary text-white">
                                <h3 class="card-title"><i class="fas fa-user"></i> Data Detail Presensi dari
                                    <strong>{{ $attendanceData->user->user_first_name }}
                                        {{ $attendanceData->user->user_last_name }}</strong></h3>
                            </div>
                            <div class="card-body">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <th><i class="fas fa-id-badge"></i> Nomor Identitas Pegawai</th>
                                            <td>{{ $attendanceData->user->user_nip }}</td>
                                        </tr>
                                        <tr>
                                            <th><i class="fas fa-user"></i> Nama Lengkap</th>
                                            <td>{{ $attendanceData->user->user_first_name }}
                                                {{ $attendanceData->user->user_last_name }}</td>
                                        </tr>
                                        <tr>
                                            <th><i class="fas fa-building"></i> Unit Kerja</th>
                                            <td>{{ $attendanceData->user->workUnits->work_unit_name }}</td>
                                        </tr>
                                        <tr>
                                            <th><i class="fas fa-briefcase"></i> Bagian</th>
                                            <td>{{ $attendanceData->user->jobTitle->job_title_name }}</td>
                                        </tr>
                                        <tr>
                                            <th><i class="fas fa-clock"></i> Jam Masuk</th>
                                            <td>{{ $attendanceData->formatToHour($attendanceData->attendance_entry_time) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th><i class="fas fa-check-circle"></i> Status Masuk</th>
                                            <td>
                                                <span
                                                    class="badge
                                                    @if ($attendanceData->attendance_entry_status === 'On Time') badge-success
                                                    @elseif($attendanceData->attendance_entry_status === 'Late') badge-warning
                                                    @else badge-danger @endif">
                                                    {{ $attendanceData->attendance_entry_status }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th><i class="fas fa-file-alt"></i> Bukti Keterlambatan/Dinas di Luar Kantor
                                            </th>
                                            <td>
                                                @if ($attendanceData->attendance_file_evidence == null)
                                                    <span class="text-danger">Tidak ada file bukti</span>
                                                @else
                                                    <a target="_blank"
                                                        href="{{ asset('storage/' . $attendanceData->attendance_file_evidence) }}"
                                                        class="btn btn-outline-primary">
                                                        <i class="fas fa-file-pdf"></i> Lihat Bukti
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th><i class="fas fa-file-alt"> </i>Logbook Harian</th>
                                            <td>
                                                @if ($attendanceData->attendance_logbook_description == null)
                                                    <span class="text-danger">Tidak ada data logbook</span>
                                                @else
                                            <td> {{ $attendanceData->attendance_logbook_description }}</td>
                                            @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <div class="row mt-4">
                                    <!-- Presensi Masuk Location -->
                                    <div class="col-sm-6">
                                        <h5><i class="fas fa-map-marker-alt"></i> Titik Lokasi Presensi Masuk</h5>
                                        @if ($attendanceData->attendance_entry_lat_record && $attendanceData->attendance_entry_long_record)
                                            <div id="entryMap" style="height: 300px; border: 1px solid #ccc;"></div>
                                        @else
                                            <div class="alert alert-warning">Tidak ada titik lokasi yang terekam.</div>
                                        @endif
                                    </div>

                                    <!-- Presensi Keluar Location -->
                                    <div class="col-sm-6">
                                        <h5><i class="fas fa-map-marker-alt"></i> Titik Lokasi Presensi Keluar</h5>
                                        @if ($attendanceData->attendance_exit_lat_record && $attendanceData->attendance_exit_long_record)
                                            <div id="exitMap" style="height: 300px; border: 1px solid #ccc;"></div>
                                        @else
                                            <div class="alert alert-warning">Tidak ada titik lokasi yang terekam.</div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Form for Employees -->
                                @if (Auth::user()->jobTitle->job_title_role == 'Secretary' ||
                                        (Auth::user()->jobTitle->job_title_role == 'Head of Sub Unit' &&
                                            $attendanceData->user->jobTitle->job_title_role != 'Secretary') ||
                                        (Auth::user()->jobTitle->job_title_role == 'Head of Unit' &&
                                            Auth::user()->user_work_unit == $attendanceData->user->user_work_unit))
                                    <hr>
                                    <form method="POST" id="attendance_acceptance_form">
                                        @csrf
                                        <input type="hidden" name="attendance_id"
                                            value="{{ $attendanceData->attendance_id }}">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="kedinasan"><i class="fas fa-check"></i> Pilih Keputusan untuk
                                                    Presensi</label>
                                                <select class="custom-select rounded-0" name="attendance_entry_status"
                                                    id="attendance_entry_status">
                                                    <option selected disabled>-- Pilih Keputusan --</option>
                                                    <option value="On Time">Tepat Waktu</option>
                                                    <option value="Late">Terlambat</option>
                                                    <option value="Invalid">Invalid</option>
                                                </select>
                                            </div>
                                            <div class="card-footer">
                                                <button type="submit" class="btn btn-primary"><i
                                                        class="fas fa-paper-plane"></i> Submit</button>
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
            const updateEmployeeAttendanceBaseUrl =
                "{{ route('api.attendance-approval-with-interference', ['attendanceId' => ':attendanceId']) }}";
            const updateEmployeeAttendance = updateEmployeeAttendanceBaseUrl.replace(':attendanceId',
                attendanceId);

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

        function initMap() {
            // Initialize Maps if lat/long exist
            @if ($attendanceData->attendance_entry_lat_record && $attendanceData->attendance_entry_long_record)
                let entryLatLng = {
                    lat: parseFloat("{{ $attendanceData->attendance_entry_lat_record }}"),
                    lng: parseFloat("{{ $attendanceData->attendance_entry_long_record }}")
                };
                let entryMap = new google.maps.Map(document.getElementById("entryMap"), {
                    zoom: 15,
                    center: entryLatLng
                });
                new google.maps.Marker({
                    position: entryLatLng,
                    map: entryMap,
                    title: "Lokasi Presensi Masuk"
                });
            @endif

            @if ($attendanceData->attendance_exit_lat_record && $attendanceData->attendance_exit_long_record)
                let exitLatLng = {
                    lat: parseFloat("{{ $attendanceData->attendance_exit_lat_record }}"),
                    lng: parseFloat("{{ $attendanceData->attendance_exit_long_record }}")
                };
                let exitMap = new google.maps.Map(document.getElementById("exitMap"), {
                    zoom: 15,
                    center: exitLatLng
                });
                new google.maps.Marker({
                    position: exitLatLng,
                    map: exitMap,
                    title: "Lokasi Presensi Keluar"
                });
            @endif
        }
    </script>
@endpush

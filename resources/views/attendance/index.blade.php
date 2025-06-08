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
                            <li class="breadcrumb-item active">Data Pegawai Pegawai</li>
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
                                <div class="row justify-content-around">
                                    <div class="col-sm-10">
                                        <h2 class="card-title">Data Seluruh Presensi</h3>
                                    </div>
                                    @if (Auth::user()->orgUnit->role_level < 6)
                                        <div class="col-sm-2">
                                            <a href="{{ route('attendance.manual') }}" class="btn btn-default mr-2">
                                                <i class="far fa-calendar-alt"></i> + Tambah Data Presensi
                                            </a>

                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="card-body">

                                <div class="col-sm-12">
                                    <div class="row mb-3">
                                        <div class="col-md-12">
                                            <label for="dateRange">Filter by Date Range:</label>
                                            <div class="input-group">
                                                <div class="row">
                                                    <button type="button" class="btn btn-default mr-2" id="dateRange">
                                                        <i class="far fa-calendar-alt"></i> Filter berdasarkan Tanggal
                                                    </button>
                                                    <button type="button" class="btn btn-primary mr-2" id="applyFilter">
                                                        <i class="fas fa-filter"></i> Cari Data
                                                    </button>
                                                    <button type="button" class="btn btn-secondary"
                                                        onclick="window.location.reload()">
                                                        <i class="fas fa-sync-alt"></i> Reset Data
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <table id="attendanceTable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>NIP</th>
                                            <th>Nama</th>
                                            <th>Jam Masuk</th>
                                            <th>Jam Keluar</th>
                                            <th>Status Jam Masuk</th>
                                            <th>Status Jam Keluar</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($attendanceHistory as $attendance)
                                            <tr>
                                                <td>{{ $attendance->user->user_nip ?? 'Belum ada data' }}</td>
                                                <td>
                                                    <a
                                                        href="{{ route('attendance.edit', ['attendanceId' => $attendance->attendance_id]) }}">
                                                        {{ $attendance->user->user_first_name ?? '' }}
                                                        {{ $attendance->user->user_last_name ?? '' }}
                                                    </a>
                                                </td>
                                                <td>{{ $attendance->getFormattedDateAttendance('attendance_entry_time') ?? 'Belum ada data' }}
                                                </td>
                                                <td>{{ $attendance->getFormattedDateAttendance('attendance_exit_time') ?? 'Belum ada data' }}
                                                </td>
                                                <td>
                                                    @if (
                                                        $attendance->attendance_entry_status === 'On Hold' &&
                                                            (Auth::user()->orgUnit->org_unit_name == 'Kasubag' ||
                                                                Auth::user()->orgUnit->org_unit_name == 'Kepala Bidang' ||
                                                                Auth::user()->orgUnit->org_unit_name == 'Sekretaris'))
                                                        <a
                                                            href="{{ route('attendance.edit', ['attendanceId' => $attendance->attendance_id]) }}">
                                                            {{ $attendance->attendance_entry_status }} - <i
                                                                class="fas fa-edit"></i> Tinjau Presensi
                                                        </a>
                                                    @else
                                                        {{ $attendance->getTranslatedStatusAttribute() ?? 'Belum ada data' }}
                                                    @endif
                                                </td>
                                                <td>{{ $attendance->getTranslatedExitStatusAttribute() ?? 'Belum ada data' }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>


                                </table>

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
        document.addEventListener("DOMContentLoaded", function() {
            // Initialize DataTable with preloaded data
            $("#attendanceTable").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "colvis"]
            }).buttons().container().appendTo('#attendanceTable_wrapper .col-md-6:eq(0)');

            let startDate = '';
            let endDate = '';

            // Fetch and update data when a date range is selected
            async function fetchAttendanceData(startDate = '', endDate = '') {
                const updateEmployeeAttendanceBaseUrl =
                    "{{ route('attendance.edit', ['attendanceId' => ':attendanceId']) }}";

                try {
                    if (!startDate || !endDate) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Data Tidak Tersedia',
                            text: `Data presensi dari ${startDate} to ${endDate} tidak tersedia!`,
                        });
                        return;
                    }

                    console.log("Sending startDate:", startDate, "endDate:", endDate); // Debugging log

                    const response = await axios.get('/api/attendance-history-for-web', {
                        params: {
                            start_date: startDate,
                            end_date: endDate,
                        }
                    });

                    console.log("API Response:", response.data); // Log response for debugging

                    // ✅ Check API response for warning instead of treating it as an error
                    if (response.data.status === 'warning') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Tidak Ditemukan',
                            text: response.data.message,
                        });
                        return;
                    }

                    // ✅ If response has data, populate the table
                    const table = $("#attendanceTable").DataTable();
                    table.clear();

                    response.data.data.forEach(attendance => {
                        const updateAttendanceData = updateEmployeeAttendanceBaseUrl.replace(
                            ':attendanceId', attendance.attendance_id);

                        table.row.add([
                            attendance.user.user_nip || 'N/A',
                            `<a href="${updateAttendanceData}">${attendance.user.user_first_name} ${attendance.user.user_last_name}</a>`,
                            attendance.attendance_entry_time || 'N/A',
                            attendance.attendance_exit_time || 'N/A',
                            attendance.attendance_entry_status === 'On Hold' ?
                            `<a href="${updateAttendanceData}">${attendance.attendance_entry_status} - <i class="fas fa-edit"></i> Tinjau Presensi </a>` :
                            (attendance.attendance_entry_status || 'N/A'),
                            attendance.attendance_exit_status || 'N/A',
                        ]).draw();
                    });

                } catch (error) {
                    // ✅ Differentiate between API warnings & real errors
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Terjadi kesalahan dalam mengambil data presensi!',
                    });

                    console.error('Error fetching attendance data:', error.response?.data || error.message);
                }
            }


            // Initialize daterangepicker
            $('#dateRange').daterangepicker({
                locale: {
                    format: 'YYYY-MM-DD'
                },
                autoUpdateInput: false,
            });

            // Set startDate and endDate when a range is selected
            $('#dateRange').on('apply.daterangepicker', function(ev, picker) {
                startDate = picker.startDate.format('YYYY-MM-DD');
                endDate = picker.endDate.format('YYYY-MM-DD');
                $(this).text(`${startDate} - ${endDate}`);
            });

            // Apply filter when button is clicked
            document.getElementById('applyFilter').addEventListener('click', function() {
                if (!startDate || !endDate) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Warning',
                        text: 'Please select a date range before applying the filter.',
                    });
                    return;
                }

                // Fetch data with the selected date range
                fetchAttendanceData(startDate, endDate);
            });
        });
    </script>
@endpush

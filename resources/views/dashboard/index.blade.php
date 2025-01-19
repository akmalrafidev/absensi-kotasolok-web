@extends('layouts.main')

@section('container')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Dashboard</h1>
                        <h2> Welcome, {{ Auth::user()->user_first_name }}!</h2>
                        <p>Role: {{ $role }}</p>

                        <div class="row">
                            <div class="col-lg-3 col-6">
                                <div class="small-box bg-primary">
                                    <div class="inner">
                                        <h3>{{ $todayAttendanceCount }}</h3>
                                        <p>Today's Attendance</p>
                                    </div>
                                    <div class="icon">
                                        <i class="ion ion-person"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-6">
                                <div class="small-box bg-warning">
                                    <div class="inner">
                                        <h3>{{ $leaveCount }}</h3>
                                        <p>Leave</p>
                                    </div>
                                    <div class="icon">
                                        <i class="ion ion-bag"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-6">
                                <div class="small-box bg-danger">
                                    <div class="inner">
                                        <h3>{{ $lateCount }}</h3>
                                        <p>Late Attendance</p>
                                    </div>
                                    <div class="icon">
                                        <i class="ion ion-alert-circled"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-6">
                                <div class="small-box bg-success">
                                    <div class="inner">
                                        <h3>{{ $earlyExitCount }}</h3>
                                        <p>Early Exit</p>
                                    </div>
                                    <div class="icon">
                                        <i class="ion ion-clock"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr><hr><hr>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">Dashboard v1</li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <!-- Small boxes (Stat box) -->
                <div class="row">
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3>{{ $todayAttendanceCount }}</h3>

                                <p>Total Presensi</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-bag"></i>
                            </div>
                            <a href="#" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <!-- ./col -->
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-success">
                            <div class="inner">
                                {{-- <h3>53<sup style="font-size: 20px">%</sup></h3> --}}

                                <h3>{{ $leaveCount }}</h3>

                                <p>Pegawai Cuti</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-stats-bars"></i>
                            </div>
                            <a href="#" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <!-- ./col -->
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3>{{ $lateCount }}</h3>

                                <p>Pegawai Terlambat</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-person-add"></i>
                            </div>
                            <a href="#" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <!-- ./col -->
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3>{{ $earlyExitCount }}</h3>

                                <p>Pulang Lebih Awal</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-pie-graph"></i>
                            </div>
                            <a href="#" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <!-- ./col -->
                </div>
                <!-- /.row -->
                <!-- Main row -->
                <div class="row">
                    <!-- Left col -->
                    <section class="col-lg-12 connectedSortable">
                        <!-- Custom tabs (Charts with tabs)-->
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-chart-pie mr-1"></i>
                                    Daftar Presensi Hari Ini
                                </h3>
                            </div>
                            <div class="card-body">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>NIP</th>
                                            <th>Nama Pegawai</th>
                                            <th>Jabatan</th>
                                            <th>Unit Kerja</th>
                                            <th>Jam Masuk</th>
                                            <th>Jam Keluar</th>
                                            <th>Status Masuk Kerja</th>
                                            <th>Status Keluar Kerja</th>
                                        </tr>
                                    </thead>
                                    <tbody id="attendanceTableBody">
                                        <!-- Rows will be dynamically populated here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- /.card -->
                    </section>
                    <!-- /.Left col -->
                </div>
                <!-- /.row (main row) -->
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", async function() {

            let renderedAttendanceIds = new Set(); // Track rendered attendance IDs

            // Function to fetch and render attendance data
            async function fetchAndRenderAttendance() {
                try {
                    // Fetch today's attendance data
                    const response = await axios.get("api/attendance-history", {
                        headers: {
                            // 'Authorization': `Bearer ${token}`, // Pass the token here
                            'Accept': 'application/json',
                        },
                        withCredentials: true, // Ensure cookies are sent if using cookie-based auth
                    });

                    // Handle attendance data
                    const attendanceData = response.data
                        .data; // Adjust according to your API response structure
                    console.log('Attendance Data:', attendanceData);

                    // Prepare for sending the data
                    const updateEmployeeAttendanceBaseUrl =
                        "{{ route('attendance.edit', ['attendanceId' => ':attendanceId']) }}";

                    // Get the table body and clear its content to avoid duplicates
                    const tableBody = document.getElementById('attendanceTableBody');
                    tableBody.innerHTML = ''; // Clear existing rows

                    // Populate the table
                    attendanceData.forEach(attendance => {
                        const updateAttendanceData = updateEmployeeAttendanceBaseUrl.replace(
                            ':attendanceId', attendance.attendance_id);

                        const row = document.createElement('tr');
                        row.dataset.attendanceId = attendance
                            .attendance_id; // Store attendance ID for tracking

                        // Add click event listener to the entire row
                        row.addEventListener('click', () => {
                            window.location.href = updateAttendanceData;
                        });

                        // Add table row content
                        row.innerHTML = `
                <td>${attendance.user.user_nip}</td>
                <td>${attendance.user.user_first_name} ${attendance.user.user_last_name}</td>
                <td>${attendance.user.job_title.job_title_name}</td>
                <td>${attendance.user.work_units.work_unit_name}</td>
                <td>${attendance.attendance_entry_time}</td>
                <td>${attendance.attendance_exit_time ?? "Belum ada data"}</td>
                <td>${attendance.attendance_entry_status}</td>
                <td>${attendance.attendance_exit_status ?? "Belum ada data"}</td>
            `;

                        // Add the flashing background for new rows
                        row.classList.add('new-row');
                        setTimeout(() => {
                            row.classList.remove('new-row');
                        }, 3000); // Remove highlight after 3 seconds

                        // Change cursor style to indicate it's clickable
                        row.style.cursor = 'pointer';

                        // Append the row to the table body
                        tableBody.appendChild(row);

                        // Mark the row as rendered
                        renderedAttendanceIds.add(attendance.attendance_id);
                    });
                } catch (error) {
                    console.error('Error fetching attendance data:', error);

                    // Handle unauthorized error
                    if (error.response?.status === 401) {
                        alert('Your session has expired. Please log in again.');
                        sessionStorage.clear(); // Clear the session storage
                        window.location.href = "{{ route('login') }}";
                    } else {
                        alert('Failed to fetch attendance data.');
                    }
                }
            }

            // Run the function immediately on page load
            fetchAndRenderAttendance();

            // Set the function to run every 10 seconds
            setInterval(fetchAndRenderAttendance, 10000);


        });
    </script>
@endsection

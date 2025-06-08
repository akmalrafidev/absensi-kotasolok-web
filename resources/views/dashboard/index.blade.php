@extends('layouts.main')

@section('container')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Dashboard</h1>
                        <h2> Selamat datang, {{ Auth::user()->user_first_name }}!</h2>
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
                        <div class="small-box bg-primary">
                            <div class="inner">
                                <h3>{{ $todayAttendanceCount }}</h3>

                                <p>Total Presensi Hari Ini</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-person"></i>
                            </div>
                            {{-- <a href="#" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a> --}}
                        </div>
                    </div>
                    <!-- ./col -->
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-warning">
                            <div class="inner">
                                {{-- <h3>53<sup style="font-size: 20px">%</sup></h3> --}}

                                <h3>{{ $usersWithLeaveCount }}</h3>

                                <p>Data Cuti</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-stats-bars"></i>
                            </div>
                            {{-- <a href="#" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a> --}}
                        </div>
                    </div>
                    <!-- ./col -->
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3>{{ $lateCount }}</h3>

                                <p>Pegawai Terlambat</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-alert-circled"></i>
                            </div>
                            {{-- <a href="#" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a> --}}
                        </div>
                    </div>
                    <!-- ./col -->
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3>{{ $earlyExitCount }}</h3>

                                <p>Pulang Lebih Awal</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-pie-graph"></i>
                            </div>
                            {{-- <a href="#" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a> --}}
                        </div>
                    </div>
                    <!-- ./col -->
                </div>
                <!-- /.row -->

                @if (in_array(optional(Auth::user()->orgUnit)->org_unit_name, [
                        'Admin',
                        'Sekretaris',
                        'Kepala Bidang Tata Kelola',
                        'Kepala Bidang Informatika',
                        'Kepala Bidang Informasi Komunikasi Publik',
                    ]))
                    <!-- Main row -->
                    <div class="container-fluid">
                        <div class="row">
                            <!-- Employee Distribution Chart -->
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-header">
                                        <h3 class="card-title">Distribusi Pegawai Berdasarkan Unit</h3>
                                    </div>
                                    <div class="card-body">
                                        @if (empty($employeeCounts))
                                            <p class="text-center text-muted">Data belum tersedia.</p>
                                        @else
                                            <canvas id="employeeChart"></canvas>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Monthly Attendance Chart -->
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-header">
                                        <h3 class="card-title">Statistik Presensi Bulan Ini</h3>
                                    </div>
                                    <div class="card-body">
                                        @if (empty($monthlyAttendance))
                                            <p class="text-center text-muted">Data belum tersedia.</p>
                                        @else
                                            <canvas id="monthlyAttendanceChart"></canvas>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Weekly Attendance Chart -->
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-header">
                                        <h3 class="card-title">Statistik Presensi Minggu Ini</h3>
                                    </div>
                                    <div class="card-body">
                                        @if (empty($weeklyAttendance))
                                            <p class="text-center text-muted">Data belum tersedia.</p>
                                        @else
                                            <canvas id="weeklyAttendanceChart"></canvas>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Late Attendance by Work Unit Chart -->
                            @if ($role !== 'Employee')
                                <div class="col-md-4">
                                    <div class="card bg-light">
                                        <div class="card-header">
                                            <h3 class="card-title">Unit dengan Keterlambatan Tertinggi</h3>
                                        </div>
                                        <div class="card-body">
                                            @if (empty($lateByWorkUnit))
                                                <p class="text-center text-muted">Data belum tersedia.</p>
                                            @else
                                                <canvas id="lateByWorkUnitChart"></canvas>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Logbook Rating Chart -->
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-header">
                                        @if ($role === 'Employee')
                                            <h3 class="card-title">Rating Logbook Anda</h3>
                                        @else
                                            <h3 class="card-title">Rating Logbook Pegawai</h3>
                                        @endif
                                        <canvas id="logbookChart"></canvas>
                                    </div>
                                    <div class="card-body">
                                        @if (empty($logbookRatings))
                                            <p class="text-center text-muted">Data belum tersedia.</p>
                                        @else
                                            <canvas id="logbookRatingsChart"></canvas>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.row (main row) -->
                @endif

            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
    @push('scripts')
        {{-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> --}}

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const pastelColors = [
                    '#FFB6C1', '#FFDDC1', '#B5EAD7', '#A2D5F2', '#E2B3D6',
                    '#F9E79F', '#C5E1A5', '#F7CAC9', '#D4A5A5', '#C1E1C1'
                ];

                // Employee Count Chart
                @if (!empty($employeeCounts))
                    const employeeLabels = @json(array_keys($employeeCounts));
                    const employeeData = @json(array_values($employeeCounts));

                    new Chart(document.getElementById('employeeChart'), {
                        type: 'bar',
                        data: {
                            labels: employeeLabels,
                            datasets: [{
                                label: 'Jumlah Pegawai',
                                data: employeeData,
                                backgroundColor: employeeLabels.map((_, i) => pastelColors[i % pastelColors.length]),
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: { display: false }
                            },
                            scales: {
                                y: { beginAtZero: true }
                            }
                        }
                    });
                @endif

                // Monthly Attendance Chart
                @if (!empty($monthlyAttendance))
                    const monthlyLabels = @json(array_keys($monthlyAttendance));
                    const monthlyData = @json(array_values($monthlyAttendance));

                    new Chart(document.getElementById('monthlyAttendanceChart'), {
                        type: 'pie',
                        data: {
                            labels: monthlyLabels,
                            datasets: [{
                                data: monthlyData,
                                backgroundColor: monthlyLabels.map((_, i) => pastelColors[(i + 3) % pastelColors.length])
                            }]
                        },
                        options: { responsive: true }
                    });
                @endif

                // Weekly Attendance Chart
                @if (!empty($weeklyAttendance))
                    const weeklyLabels = @json(array_keys($weeklyAttendance));
                    const weeklyData = @json(array_values($weeklyAttendance));

                    new Chart(document.getElementById('weeklyAttendanceChart'), {
                        type: 'pie',
                        data: {
                            labels: weeklyLabels,
                            datasets: [{
                                data: weeklyData,
                                backgroundColor: weeklyLabels.map((_, i) => pastelColors[(i + 5) % pastelColors.length])
                            }]
                        },
                        options: { responsive: true }
                    });
                @endif

                // Late Attendance by Work Unit
                @if (!empty($lateByWorkUnit))
                    const lateLabels = @json(array_keys($lateByWorkUnit));
                    const lateData = @json(array_values($lateByWorkUnit));

                    new Chart(document.getElementById('lateByWorkUnitChart'), {
                        type: 'bar',
                        data: {
                            labels: lateLabels,
                            datasets: [{
                                label: 'Terlambat',
                                data: lateData,
                                backgroundColor: lateLabels.map((_, i) => pastelColors[(i + 7) % pastelColors.length]),
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: { display: false }
                            }
                        }
                    });
                @endif

                // Logbook Ratings Chart
                @if (!empty($logbookRatings))
                    const logbookData = @json(array_values($logbookRatings));

                    new Chart(document.getElementById('logbookRatingsChart'), {
                        type: 'pie',
                        data: {
                            labels: ['1 (Buruk)', '2', '3', '4', '5 (Bagus)'],
                            datasets: [{
                                data: logbookData,
                                backgroundColor: pastelColors.slice(0, 5)
                            }]
                        },
                        options: { responsive: true }
                    });
                @endif
            });
        </script>

    @endpush
@endsection

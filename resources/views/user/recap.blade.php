<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Presensi Pegawai</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f6f9;
        }

        .container-fluid {
            padding: 20px;
        }

        .card {
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            background-color: #fff;
        }

        .card-header {
            background-color: #007bff;
            color: white;
            border-bottom: 1px solid rgba(0, 0, 0, .125);
            padding: 15px 20px;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
        }

        .card-title {
            margin-bottom: 0;
            font-size: 1.25rem;
            font-weight: 600;
        }

        .card-body {
            padding: 20px;
        }

        hr {
            border-top: 1px solid #dee2e6;
            margin: 20px 0;
        }

        .dl-horizontal dt {
            float: left;
            width: 160px;
            overflow: hidden;
            clear: left;
            text-align: right;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .dl-horizontal dd {
            margin-left: 180px;
        }

        .table thead th {
            vertical-align: bottom;
            border-bottom: 2px solid #dee2e6;
        }

        .table td,
        .table th {
            padding: 0.5rem; /* Smaller padding for print */
            vertical-align: top;
            border-top: 1px solid #dee2e6;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0, 0, 0, 0.05);
        }

        .badge {
            padding: 0.5em 0.7em;
            border-radius: 0.25rem;
            font-size: 0.75em;
            font-weight: 700;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            display: inline-block;
        }

        .badge-info {
            background-color: #17a2b8;
            color: white;
        }

        .badge-success {
            background-color: #28a745;
            color: white;
        }

        .badge-danger {
            background-color: #dc3545;
            color: white;
        }

        .badge-secondary {
            background-color: #6c757d;
            color: white;
        }

        .img-fluid {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
        }

        /* Print Specific Styles */
        @page {
            size: A4 landscape;
            margin: 1cm;
        }

        body {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            font-size: 10pt; /* Adjust font size for print */
        }

        .print-container {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .user-profile-section,
        .attendance-section {
            page-break-inside: avoid; /* Prevent breaking within a section */
            margin-bottom: 15px; /* Add some space between sections */
        }

        /* Group the heading and table to prevent breaks between them */
        .monthly-data-group {
            page-break-inside: avoid;
            margin-bottom: 15px; /* Smaller margin for print */
        }

        .table th,
        .table td {
            padding: 0.5rem; /* Smaller padding for print */
            font-size: 9pt;
        }

        .card-header {
            padding: 10px 15px;
            font-size: 1rem;
        }

        h3 {
            font-size: 1.2rem;
            margin-top: 15px;
            margin-bottom: 10px;
        }
        /* Reduce h4 margin for print to keep it closer to the table */
        h4 {
            margin-top: 10px; /* Reduced from 24px default in Bootstrap */
            margin-bottom: 8px; /* Reduced from 16px default in Bootstrap */
            font-size: 1.1rem; /* Slightly smaller font for headings in print */
        }


        /* Hide elements not needed for print */
        .no-print {
            display: none;
        }
    </style>
</head>

<body>
    <div class="container-fluid print-container">
        <!-- Section 1: User Profile -->
        <div class="card user-profile-section">
            <div class="card-header">
                <h3 class="card-title">Data Detail dari <span style="font-weight: bold">{{ $user->user_first_name }} {{ $user->user_last_name }}</span></h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 text-center">
                        <dt>Foto Pegawai</dt>
                        <dd>
                            @if ($user->user_photo_url && file_exists(public_path('storage/' . $user->user_photo_url)))
                                <img class="img-fluid" src="{{ asset('storage/' . $user->user_photo_url) }}"
                                    alt="Foto pegawai..." style="max-height: 200px; object-fit: contain;">
                            @else
                                <img class="img-fluid" src="https://placehold.co/150x200/cccccc/333333?text=Foto+Tidak+Tersedia"
                                    alt="Foto tidak ditemukan." style="max-height: 200px; object-fit: contain;">
                            @endif
                        </dd>
                    </div>
                    <div class="col-md-9">
                        <dl class="row dl-horizontal">
                            <dt class="col-sm-4">Nomor Identitas Pegawai</dt>
                            <dd class="col-sm-8">{{ $user->user_nip ?? 'Data tidak tersedia' }}</dd>

                            <dt class="col-sm-4">Nama Lengkap</dt>
                            <dd class="col-sm-8">{{ $user->user_first_name }} {{ $user->user_last_name }}</dd>

                            {{-- Changed Jabatan to use orgUnit->org_unit_name as per user request --}}
                            <dt class="col-sm-4">Jabatan</dt>
                            <dd class="col-sm-8">{{ $user->orgUnit->org_unit_name ?? 'Data tidak tersedia' }}</dd>

                            <dt class="col-sm-4">Nomor Telepon</dt>
                            <dd class="col-sm-8">{{ $user->user_phone_number ?? 'Data tidak tersedia' }}</dd>

                            <dt class="col-sm-4">Alamat</dt>
                            <dd class="col-sm-8">Data tidak tersedia (Tidak ada di data user)</dd>

                            <dt class="col-sm-4">Unit Kerja</dt>
                            <dd class="col-sm-8">{{ $user->orgUnit->org_unit_name ?? 'Data tidak tersedia' }}</dd>

                            <dt class="col-sm-4">Periode Bekerja</dt>
                            <dd class="col-sm-8">{{ $user->workPeriod() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Monthly Attendance Data -->
        <div class="card attendance-section">
            <div class="card-header">
                <h3 class="card-title">Riwayat Presensi dan Cuti Bulanan</h3>
            </div>
            <div class="card-body">
                @forelse ($organizedData as $year => $months)
                    @foreach ($months as $monthNumber => $monthData)
                        {{-- Wrap monthly heading and table for better print page-breaking --}}
                        <div class="monthly-data-group">
                            <h4 class="mt-4 mb-3">Presensi Bulan {{ $monthData['month_name'] }} Tahun {{ $monthData['year'] }}</h4>
                            <div class="table-responsive monthly-attendance-table">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th style="width: 15%;">Tanggal</th>
                                            <th>Jam Masuk</th>
                                            <th>Status Jam Masuk</th>
                                            <th>Keterangan Jam Masuk</th>
                                            <th>Jam Keluar</th>
                                            <th>Status Jam Keluar</th>
                                            <th>Keterangan Jam Keluar</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($monthData['days'] as $dayKey => $dayInfo)
                                            <tr>
                                                <td>{{ $dayInfo['date'] }}</td>
                                                @if ($dayInfo['leave'])
                                                    <td colspan="6" class="text-center bg-warning-subtle"> {{-- Colspan adjusted to 6 --}}
                                                        Cuti: {{ $dayInfo['leave']->getTranslatedLeaveTypeAttribute() }}
                                                        @if ($dayInfo['leave']->leave_history_status === 'Approved')
                                                            (Disetujui)
                                                        @else
                                                            (Status: {{ $dayInfo['leave']->getTranslatedLeaveStatusAttribute() }})
                                                        @endif
                                                    </td>
                                                @elseif ($dayInfo['attendance'])
                                                    <td>{{ Carbon\Carbon::parse($dayInfo['attendance']->attendance_entry_time)->format('H:i') }}</td>
                                                    <td>{{ $dayInfo['attendance']->getTranslatedStatusAttribute() }}</td>
                                                    <td>{{ $dayInfo['attendance']->attendance_entry_description ?? "Tidak ada data"}}</td> {{-- Default for Keterangan Jam Masuk --}}
                                                    <td>{{ $dayInfo['attendance']->attendance_exit_time ? Carbon\Carbon::parse($dayInfo['attendance']->attendance_exit_time)->format('H:i') : 'Belum ada data' }}</td>
                                                    <td>{{ $dayInfo['attendance']->getTranslatedExitStatusAttribute() }}</td>
                                                    <td>{{ $dayInfo['attendance']->attendance_exit_description ?? "Tidak ada data"}}</td> {{-- Default for Keterangan Jam Keluar --}}
                                                @else
                                                    <td>Data tidak tersedia</td>
                                                    <td>Data tidak tersedia</td>
                                                    <td>Data tidak tersedia</td> {{-- For Keterangan Jam Masuk --}}
                                                    <td>Data tidak tersedia</td>
                                                    <td>Data tidak tersedia</td>
                                                    <td>Data tidak tersedia</td> {{-- For Keterangan Jam Keluar --}}
                                                @endif
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center">Tidak ada data presensi untuk bulan ini.</td> {{-- Colspan adjusted to 7 --}}
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                @empty
                    <p class="text-center">Tidak ada data presensi atau cuti yang tersedia untuk pengguna ini.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS CDN (optional for print, but good practice for full page) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

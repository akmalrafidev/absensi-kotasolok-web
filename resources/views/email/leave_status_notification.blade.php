<!DOCTYPE html>
<html>
<head>
    <title>Status Pengajuan Cuti</title>
    <style>
        .status {
            background-color: navy;
            color: white;
            padding: 10px;
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            border-radius: 5px;
        }
        .container {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            max-width: 600px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background: #f9f9f9;
        }
        .btn {
            display: inline-block;
            padding: 12px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            border-radius: 5px;
            text-align: center;
        }
        .btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Halo, {{ $leave->user->user_first_name }}!</h2>

        <p>Pengajuan cuti Anda untuk:</p>

        <ul>
            <li><strong>Tanggal Mulai:</strong> {{ $leave->getIndonesianFormattedDate($leave->leave_history_from) }}</li>
            <li><strong>Tanggal Akhir:</strong> {{ $leave->getIndonesianFormattedDate($leave->leave_history_to) }}</li>
        </ul>

        <p class="status">Sudah Disetujui oleh Kepala Departemen</p>

        <p>Silakan cetak formulir pengajuan tersebut untuk ditandatangani.</p>

        <p><a href="https://eattend-thesis.site/leave/show/{{ $leave->leave_history_id }}" class="btn btn-success">Lihat Detail Pengajuan</a></p>

        <p>Terima kasih.</p>

        <p>E-Attend - Presensi Online Pegawai</strong></p>
    </div>
</body>
</html>

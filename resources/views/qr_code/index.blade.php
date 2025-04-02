<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code Scanning - E-Attend</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- QR Code Generator -->
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs/qrcode.min.js"></script>
    <!-- Axios -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <style>
        /* Background */
        body {
            background-color: #3d5191;
            /* Soft blue */
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        /* Centered container */
        .qr-container {
            max-width: 900px;
            width: 100%;
            padding: 20px;
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        /* QR code styling */
        #qrCodeCanvas {
            display: flex;
            justify-content: center;
            padding: 15px;
        }

        /* Table styling */
        .table-hover tbody tr:hover {
            background-color: #e3f2fd;
            /* Light blue */
            transition: background-color 0.3s ease-in-out;
        }

        .table-container {
            overflow-x: auto;
        }

        #finished-message {
            color: white;
            text-align: center
        }
    </style>
</head>

<body>

    <div class="qr-container" id="qr-container">
        <h3><i class="fas fa-qr-code"></i> QR Code Presensi</h3>
        <p>Silahkan scan QR Code ini pada aplikasi presensi</p>

        <div id="qrCodeCanvas"></div>
        <p><strong>Berlaku dari:</strong> <span id="validBy">Loading...</span></p>
        <p><strong>Berlaku sampai:</strong> <span id="validUntil">Loading...</span></p>

        <div class="alert alert-warning" role="alert">
            <span id="countdown"></span>
        </div>


        <div class="table-container mt-3">
            <table id="attendanceTable" class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>NIP</th>
                        <th>Nama Pegawai</th>
                        <th>Jabatan</th>
                        <th>Unit Kerja</th>
                        <th>Jam Masuk</th>
                        <th>Jam Keluar</th>
                        <th>Status Masuk</th>
                        <th>Status Keluar</th>
                    </tr>
                </thead>
                <tbody id="attendanceTableBody">
                    <!-- Data populated dynamically -->
                </tbody>
            </table>
        </div>
    </div>

    <div id="finished-message">
        <h2>QR Code untuk Presensi sudah selesai</h2>
        <p>Semangat untuk bekerja hari ini!</p>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const qrCodeSection = document.getElementById("qr-container");
            const finishedMessageSection = document.getElementById("finished-message");
            var isFinish = false

            finishedMessageSection.style.display = "none"

            // Full-screen function
            function openFullScreen() {
                let docElement = document.documentElement;
                if (docElement.requestFullscreen) {
                    docElement.requestFullscreen();
                } else if (docElement.mozRequestFullScreen) {
                    docElement.mozRequestFullScreen();
                } else if (docElement.webkitRequestFullscreen) {
                    docElement.webkitRequestFullscreen();
                } else if (docElement.msRequestFullscreen) {
                    docElement.msRequestFullscreen();
                }
            }
            setTimeout(() => openFullScreen(), 500);

            // Generate QR Code
            async function generateQrCode() {
                try {
                    const response = await axios.post('{{ route('api.qr-code.generate') }}');
                    const {
                        status,
                        message,
                        data
                    } = response.data;

                    if (status === 'success') {
                        // Swal.fire({ title: 'QR Code Baru!', text: message, icon: 'success', timer: 1500 });

                        document.getElementById('validBy').textContent = data.valid_by;
                        document.getElementById('validUntil').textContent = data.valid_until;

                        const qrCodeCanvas = document.getElementById('qrCodeCanvas');
                        qrCodeCanvas.innerHTML = '';

                        new QRCode(qrCodeCanvas, data.code.toString());

                        document.getElementById('validUntil').textContent = data.valid_until;
                        startCountdown(data.valid_until);

                    }
                } catch (error) {
                    Swal.fire({
                        // title: "Waktu sudah habis!",
                        // text: "Waktu untuk scan QR Code sudah habis. Silahkan submit presensi manual!",
                        // icon: 'warning'
                        title: "Terjadi kesalahan!",
                        text: "Error: QR Code tidak dapat digenerate karena terjadi kesalahan pada sistem. Silahkan coba refresh kembali",
                        icon: 'warning'
                    });
                    console.error(error);

                    isFinish = true

                    qrCodeSection.style.display = "none"
                    finishedMessageSection.style.display = "block"

                }
            }

            if (isFinish = true) {
                setInterval(generateQrCode, 1 * 15000);
                generateQrCode();
            }

            function startCountdown(validUntil) {
                const countdownElement = document.getElementById(
                    'countdown'); // Ensure you have an element for this
                const expiryTime = new Date(validUntil).getTime();

                const timer = setInterval(() => {
                    const now = new Date().getTime();
                    const timeRemaining = Math.max(0, Math.floor((expiryTime - now) /
                        1000)); // Prevent negative values

                    countdownElement.textContent = `Waktu tersisa: ${timeRemaining} detik`;

                    if (timeRemaining <= 0) {
                        clearInterval(timer);
                        countdownElement.textContent = "QR Code telah kedaluwarsa!";
                    }
                }, 1000);
            }


            // Fetch and render attendance data
            async function fetchAndRenderAttendance() {
                try {
                    const response = await axios.get('{{ route('api.attendance-history-for-web') }}');
                    const attendanceData = response.data.data;
                    const tableBody = document.getElementById('attendanceTableBody');

                    tableBody.innerHTML = ''; // Clear table

                    attendanceData.forEach(attendance => {
                        const row = document.createElement('tr');

                        row.innerHTML = `
                            <td>${attendance.user.user_nip}</td>
                            <td>${attendance.user.user_first_name} ${attendance.user.user_last_name}</td>
                            <td>${attendance.user.job_title.job_title_name}</td>
                            <td>${attendance.user.work_units.work_unit_name}</td>
                            <td>${attendance.attendance_entry_time || 'Belum ada data'}</td>
                            <td>${attendance.attendance_exit_time || 'Belum ada data'}</td>
                            <td>${attendance.attendance_entry_status}</td>
                            <td>${attendance.attendance_exit_status || 'Belum ada data'}</td>
                        `;

                        tableBody.appendChild(row);
                    });
                } catch (error) {
                    console.error('Error fetching attendance:', error);
                    // Swal.fire({
                    //     title: "Error!",
                    //     text: "Failed to fetch attendance data.",
                    //     icon: 'error'
                    // });
                }
            }

            if (isFinish = true) {
                setInterval(fetchAndRenderAttendance, 10000);
                fetchAndRenderAttendance();
            }

        });
    </script>

</body>

</html>

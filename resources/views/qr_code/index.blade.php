@extends('layouts.main')

@section('container')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">QR Code Scanning</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">QR Code Scanning</li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-qr-code mr-1"></i>
                                    QR Code Scan
                                </h3>
                            </div><!-- /.card-header -->
                            {{-- <div class="card-body">
                                <p>Current QR Code: <img id="qrCode" src="" alt="QR Code"
                                        style="max-width: 200px; height: auto;" /></p>

                                <p>Valid From: <span id="validBy">Loading...</span></p>
                                <p>Valid Until: <span id="validUntil">Loading...</span></p>
                            </div> --}}


                            <div class="card-body">
                                <p>Current QR Code:</p>
                                <div id="qrCodeCanvas"></div>
                                <p>Valid From: <span id="validBy">Loading...</span></p>
                                <p>Valid Until: <span id="validUntil">Loading...</span></p>
                            </div>
                            <table id="attendanceTable" class="table table-bordered table-striped">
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
                </div>
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>


    @push('scripts')
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Function to request full-screen mode
                function openFullScreen() {
                    let docElement = document.documentElement; // Get the full document

                    if (docElement.requestFullscreen) {
                        docElement.requestFullscreen();
                    } else if (docElement.mozRequestFullScreen) { // Firefox
                        docElement.mozRequestFullScreen();
                    } else if (docElement.webkitRequestFullscreen) { // Chrome, Safari, and Opera
                        docElement.webkitRequestFullscreen();
                    } else if (docElement.msRequestFullscreen) { // IE/Edge
                        docElement.msRequestFullscreen();
                    }
                }

                // Call full-screen function after a short delay to prevent user blocking
                setTimeout(() => {
                    openFullScreen();
                }, 500); // Delay for smooth execution
            });

            $(document).ready(function() {
                // const token = sessionStorage.getItem('auth_token');

                // restrictAccess(['Employee', 'Head of Unit', 'Head of Department', 'Secretary']);

                async function generateQrCode() {
                    try {
                        const response = await axios.post(
                            '{{ route('api.qr-code.generate') }}'
                        );

                        const {
                            status,
                            message,
                            data
                        } = response.data;

                        if (status === 'success') {
                            Swal.fire({
                                title: 'QR Code Baru!',
                                text: message,
                                icon: 'success',
                                timer: 1500,
                                timerProgressBar: true,
                                confirmButtonText: 'OK',
                            });

                            // Update the UI with the new QR code data
                            $('#validBy').text(data.valid_by);
                            $('#validUntil').text(data.valid_until);

                            // Ensure the QR code data is valid
                            if (!data.code || typeof data.code !== 'string') {
                                console.error('Invalid QR code data:', data.code);
                                return;
                            }
                            // Generate the QR code in the frontend
                            const getCode = data.code.toString(); // Ensure the code is a string
                            const qrCodeCanvas = document.getElementById('qrCodeCanvas');
                            qrCodeCanvas.innerHTML = ''; // Clear previous QR code

                            console.log('QR Code Data:', data.code);
                            console.log('Type of Data:', typeof data.code);


                            new QRCode(qrCodeCanvas, getCode, function(error) {
                                if (error) {
                                    console.error('Error generating QR code!', error);
                                } else {
                                    console.log('QR code successfully generated:', getCode);
                                }
                            });


                        }
                    } catch (error) {
                        if (error.response && error.response.status === 403) {
                            Swal.fire({
                                title: "Time's up!",
                                text: error.response.data.message,
                                icon: 'info',
                                confirmButtonText: 'Go to Dashboard',
                            }).then(() => {
                                window.location.href = '{{ route('dashboard') }}';
                            });
                        } else {
                            Swal.fire({
                                title: 'Error!',
                                text: 'An unexpected error occurred while generating the QR code.',
                                icon: 'error',
                                confirmButtonText: 'Retry',
                            });
                        }

                        console.error('Error generating QR Code:', error);
                    }
                }


                // Automatically generate QR code every 1 minutes
                setInterval(generateQrCode, 1 * 60 * 1000);

                // Call the function initially to generate the first QR code
                generateQrCode();



            });

            document.addEventListener("DOMContentLoaded", async function() {

                let renderedAttendanceIds = new Set(); // Track rendered attendance IDs

                // Function to fetch and render attendance data
                async function fetchAndRenderAttendance() {
                    try {
                        // Fetch today's attendance data
                        const response = await axios.get('{{ route('api.attendance-history-for-web') }}');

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
    @endpush
@endsection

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
                    <div class="col-sm-6">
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

                        </div>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>


    @push('scripts')
        <script>
            $(document).ready(function() {
                // const token = sessionStorage.getItem('auth_token');

                // restrictAccess(['Employee', 'Head of Unit', 'Head of Department', 'Secretary']);

                async function generateQrCode() {
                    try {
                        const response = await axios.post(
                            '{{ route('api.qr-code.generate') }}', {}, {
                                // headers: {
                                //     Authorization: `Bearer ${token}`,
                                // },
                            }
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
        </script>
    @endpush
@endsection

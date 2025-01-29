<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} - E-Presensi</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
    <!-- icheck bootstrap -->
    <link rel="stylesheet" href="../../plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="../../dist/css/adminlte.min.css">

    {{-- Custom JS --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body class="hold-transition login-page">
    <div class="login-box">
        <div class="login-logo">
            <a href="#"><b>E-Presensi</b> Login</a>
        </div>

        <div class="card">
            <div class="card-body login-card-body">
                <p class="login-box-msg">Sign in to start your session</p>

                <div class="input-group mb-3">
                    <input type="text" id="user_nip" class="form-control"
                        placeholder="Nomor Identitas Pegawai (NIP)">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-envelope"></span>
                        </div>
                    </div>
                </div>
                <div id="error-user-nip" class="text-danger"></div> <!-- Error message for NIP -->

                <div class="input-group mb-3">
                    <input type="password" id="user_password" class="form-control" placeholder="Password">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>
                <div id="error-user-password" class="text-danger"></div> <!-- Error message for Password -->

                <div id="error-general" class="alert alert-danger d-none"></div> <!-- General error message -->

                <div class="row">
                    <div class="col-12">
                        <a href="#" id="loginButton" class="btn btn-primary btn-block">Sign In</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- /.login-box -->

    <!-- jQuery -->
    <script src="../../plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="../../dist/js/adminlte.min.js"></script>
    {{-- Sweetalert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const loginButton = document.getElementById('loginButton');

            loginButton.addEventListener('click', async function(e) {
                // alert('alerttt')
                e.preventDefault(); // Prevent the default `<a>` click behavior

                // Clear previous errors
                document.getElementById('error-user-nip').textContent = '';
                document.getElementById('error-user-password').textContent = '';
                const generalError = document.getElementById('error-general');
                generalError.classList.add('d-none');
                generalError.textContent = '';

                // Collect form data
                const userNip = document.getElementById('user_nip').value;
                const userPassword = document.getElementById('user_password').value;

                try {
                    // Make an AJAX request to the server
                    const response = await axios.post('{{ route('login-process') }}', {
                        user_nip: userNip,
                        user_password: userPassword,
                    });

                    // On success, redirect to the dashboard
                    window.location.href = '/dashboard';
                } catch (error) {
                    // Handle errors
                    if (error.response?.status === 401) {
                        const errors = error.response?.data?.errors;

                        if (errors?.message) {
                            generalError.textContent = errors.message;
                            generalError.classList.remove('d-none');
                        }
                    } else if (error.response?.status === 422) {
                        // Validation errors
                        const validationErrors = error.response?.data?.errors;
                        if (validationErrors?.user_nip) {
                            document.getElementById('error-user-nip').textContent = validationErrors
                                .user_nip[0];
                        }
                        if (validationErrors?.user_password) {
                            document.getElementById('error-user-password').textContent =
                                validationErrors.user_password[0];
                        }
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'An unexpected error occurred. Please try again.',
                        });
                    }

                    console.error('Error:', error.response?.data || error.message);
                }
            });
        });
    </script>
</body>

</html>

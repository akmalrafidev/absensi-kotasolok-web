<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Attend</title>
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .login-container {
            display: flex;
            height: 100vh;
            justify-content: center;
            align-items: center;
            background: #3d5191;
        }
        .login-box {
            display: flex;
            width: 75%;
            height: 75vh;
            background: white;
            border-radius: 12px;
            overflow: hidden;
        }
        .login-image {
            flex: 1;
            background: url('{{ asset('dist/img/office-login-background.jpg') }}') no-repeat center center;
            background-size: cover;
        }
        .login-form {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            padding: 48px;
        }
        .login-form img {
            margin-bottom: 24px;
        }
        .login-box-msg {
            font-size: 18px;
            font-weight: 500;
            margin-bottom: 16px;
        }
        .input-group {
            margin-bottom: 16px;
        }
        .btn-primary {
            background-color: #3d5191;
            border: none;
            padding: 12px;
            font-size: 16px;
            width: 100%;
            border-radius: 8px;
        }
        .btn-primary:hover {
            background-color: #324275;
        }
        @media (max-width: 768px) {
            .login-image {
                display: none;
            }
            .login-box {
                width: 100%;
                height: auto;
                border-radius: 0;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="login-image"></div>
            <div class="login-form">
                <img src="{{ asset('dist/img/logo-eattend-web.png') }}" alt="Logo" width="100">
                <h2>Selamat Datang di E-Attend!</h2>
                <p class="login-box-msg">Silahkan masuk untuk melanjutkan.</p>
                <form action="{{ route('login-process') }}" method="post">
                    @csrf

                    @error('errors')
                        <p class="alert alert-danger">{{ $message }}</p>
                    @enderror

                    <div class="input-group">
                        <input type="text" id="user_nip" class="form-control" placeholder="Nomor Identitas Pegawai (NIP)" name="user_nip" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-user"></span>
                            </div>
                        </div>
                    </div>

                    <div class="input-group">
                        <input type="password" id="user_password" class="form-control" placeholder="Password" name="user_password" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-eye-slash" id="togglePassword" style="cursor: pointer;"></span>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Login</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function() {
            let passwordField = document.getElementById('user_password');
            let icon = this;
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            } else {
                passwordField.type = 'password';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            }
        });

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session('success') }}'
            });
        @endif
    </script>
</body>
</html>

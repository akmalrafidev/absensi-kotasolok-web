<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unauthorized Access</title>
    <!-- Lottie Web -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.9.6/lottie.min.js"></script>
    <!-- Optional: Font Awesome for Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <!-- Optional: Styling -->
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f8f9fa;
            color: #343a40;
        }
        #lottieUnauthorized {
            width: 300px;
            height: 300px;
            margin-bottom: 20px;
        }
        h1 {
            font-size: 2.5rem;
            margin: 10px 0;
        }
        p {
            font-size: 1.2rem;
            margin-bottom: 20px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            font-size: 1rem;
            color: #fff;
            background-color: #007bff;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }
        .btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <!-- Lottie Animation -->
    <div id="lottieUnauthorized"></div>

    <!-- Unauthorized Message -->
    <h1>Oops! Akses Anda dihentikan!</h1>
    <p>Anda tidak memiliki izin untuk mengakses halaman ini. 😢</p>

    <!-- Back to Dashboard Button -->
    <a href="{{ route('dashboard') }}" class="btn">
        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
    </a>

    <script>
        // Load Lottie Animation
        lottie.loadAnimation({
            container: document.getElementById('lottieUnauthorized'), // Target element ID
            renderer: 'svg',
            loop: true,
            autoplay: true,
            path: '{{ asset("lottie/unauthorized.json") }}' // Path to Lottie JSON file
        });
    </script>
</body>
</html>

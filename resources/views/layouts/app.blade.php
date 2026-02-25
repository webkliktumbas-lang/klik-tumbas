<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>KlikTumbas - @yield('title', 'Dashboard')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        /* Layout dasar sticky footer */
        html, body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(173, 216, 230, 0.4), transparent 50%),
                radial-gradient(circle at bottom right, rgba(135, 206, 250, 0.4), transparent 50%),
                repeating-linear-gradient(
                    45deg,
                    rgba(255, 255, 255, 0.05) 0px,
                    rgba(255, 255, 255, 0.05) 2px,
                    transparent 2px,
                    transparent 6px
                ),
                linear-gradient(180deg, #e0f7fa, #b3e5fc);
            color: #333;
            overflow-x: hidden;
        }

        main {
            flex: 1; /* konten isi akan memenuhi ruang sisa */
        }

        .navbar-custom {
            background-color: #0094f9;
        }

        .navbar-brand span:first-child {
            color: white;
            font-weight: bold;
        }

        .navbar-brand span:last-child {
            color: #ffff00;
            font-weight: bold;
        }

        footer {
            background-color: #0094f9;
            color: white;
            text-align: center;
            padding: 15px 0;
        }

        /* Responsif */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                align-items: flex-start;
                padding: 12px 20px;
            }
            .navbar .menu {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
                margin-top: 10px;
                width: 100%;
            }
            .navbar input[type="text"] {
                width: 100%;
                margin-top: 10px;
            }
            .banner img {
                max-height: 250px;
                border-radius: 10px;
            }
            .section-title {
                font-size: 22px;
            }
        }

        @media (max-width: 480px) {
            .card-container {
                grid-template-columns: 1fr; 
                padding: 0 10px;
            }
            .card img {
                width: 100px;
                height: 100px;
            }
            .btn {
                width: 100%;
                padding: 12px 0;
            }
            footer {
                font-size: 12px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    {{-- HEADER --}}
    @include('layouts.header')

    {{-- KONTEN --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    @include('layouts.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

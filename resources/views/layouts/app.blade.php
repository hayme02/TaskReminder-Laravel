<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Reminder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .hero {
            background: linear-gradient(135deg, #5f77c0, #5f77c0);
            color: white;
            padding: 70px 0;
        }

        .section-title {
            font-weight: bold;
            color: #0c0d0e;
        }

        .card-custom {
            border: none;
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .card-custom:hover {
            transform: translateY(-5px);
        }

        footer {
            background-color: #f8f9fa;
            color: #0c0d0e;
        }

        /* HEADER TABEL */
        .table-custom thead th {
            background-color: #5f77c0 !important;
            color: white !important;
        }

        /* MENU CARD */
        .menu-card {0
            transition: 0.3s;
        }

        .menu-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>

    @include('components.navbar')

    @yield('content')

    @include('components.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
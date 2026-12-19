<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Lapor Tamu RW 05') - Guest Reporting System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #0b1410;
            --bg-card: #111d17;
            --bg-input: #0e1813;
            --border-emerald: #2d4a3a;
            --accent-emerald: #58936e;
            --accent-bright: #6ee7b7;
            --text-main: #e4ede8;
            --text-muted: #94a89d;
        }
        body {
            background-color: var(--bg-dark);
            color: var(--text-main);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }
        .navbar-emerald {
            background-color: #8ba897;
            color: #0b1410;
        }
        .navbar-emerald a, .navbar-emerald span, .navbar-emerald button {
            color: #0b1410 !important;
            font-weight: 600;
        }
        .card-dark {
            background-color: var(--bg-card);
            border: 1px solid var(--border-emerald);
            border-radius: 10px;
        }
        .form-control-dark, .form-select-dark {
            background-color: var(--bg-input);
            border: 1px solid var(--border-emerald);
            color: var(--text-main);
        }
        .form-control-dark:focus, .form-select-dark:focus {
            background-color: var(--bg-input);
            border-color: var(--accent-bright);
            color: #ffffff;
            box-shadow: 0 0 0 0.2rem rgba(110, 231, 183, 0.15);
        }
        .form-control-dark::placeholder {
            color: #6b8074;
        }
        .btn-emerald {
            background-color: var(--accent-emerald);
            border: 1px solid #6ba882;
            color: #ffffff;
            font-weight: 600;
        }
        .btn-emerald:hover {
            background-color: #4a7f5e;
            color: #ffffff;
        }
        .btn-outline-emerald {
            border: 1px solid var(--border-emerald);
            color: var(--text-main);
            background-color: transparent;
        }
        .btn-outline-emerald:hover {
            background-color: #192b22;
            color: #ffffff;
        }
        .table-dark-custom {
            --bs-table-bg: #111d17;
            --bs-table-striped-bg: #15241c;
            --bs-table-color: #e4ede8;
            --bs-table-border-color: #2d4a3a;
        }
        .text-emerald { color: var(--accent-bright); }
        .text-muted-custom { color: var(--text-muted); }
        .upload-zone {
            border: 2px dashed var(--border-emerald);
            background-color: var(--bg-input);
            border-radius: 8px;
            padding: 28px;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s;
        }
        .upload-zone:hover { border-color: var(--accent-bright); }
        @media print {
            body { background: #ffffff !important; color: #000000 !important; }
            .no-print { display: none !important; }
            .card-dark { border: 1px solid #333 !important; background: #ffffff !important; color: #000 !important; }
            .text-emerald, .text-muted-custom { color: #000000 !important; }
        }
    </style>
    @stack('styles')
</head>
<body>
    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
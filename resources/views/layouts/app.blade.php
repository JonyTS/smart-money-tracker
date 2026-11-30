<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Smart Money Tracker - Laravel + MySQL')</title>

    <link href="https://fonts.googleapis.com/css2?family=Architects+Daughter&family=Patrick+Hand&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">

    <style>
        :root {
            --ink-black: #1e2022;
            --neon-green: #00e676;
            --neon-red: #ff5252;
        }

        .sketch-card {
            border: 2.5px solid var(--ink-black) !important;
            border-radius: 16px !important;
            background: #ffffff;
            box-shadow: 6px 6px 0px var(--ink-black) !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            transform-style: preserve-3d;
        }
        .sketch-card:hover {
            box-shadow: 9px 9px 0px var(--ink-black) !important;
        }

        .btn-sketch {
            border: 2px solid var(--ink-black) !important;
            border-radius: 12px !important;
            box-shadow: 4px 4px 0px var(--ink-black) !important;
            font-weight: bold !important;
            transition: all 0.12s ease !important;
        }
        .btn-sketch:hover {
            transform: translate(-2px, -2px);
            box-shadow: 6px 6px 0px var(--ink-black) !important;
        }
        .btn-sketch:active {
            transform: translate(3px, 3px) !important;
            box-shadow: 1px 1px 0px var(--ink-black) !important;
        }

        .sketch-pill {
            border: 2px solid var(--ink-black);
            border-radius: 14px;
            padding: 3px 12px;
            font-weight: bold;
            box-shadow: 2px 2px 0px var(--ink-black);
            display: inline-block;
        }
    </style>

    @stack('styles')
</head>
<body class="@yield('body_class', 'sketch-paper')">

    @yield('content')
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
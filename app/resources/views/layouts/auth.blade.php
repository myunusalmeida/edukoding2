<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <style>
        body {
            background: radial-gradient(circle at top, #e2e8f0 0%, #f1f5f9 40%, #f8fafc 100%);
            min-height: 100vh;
        }

        .auth-main {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .auth-card {
            width: 100%;
            max-width: 480px;
            background: #ffffff;
            border-radius: 1.25rem;
            padding: 2.5rem;
            box-shadow: 0 25px 45px rgba(15, 23, 42, 0.2);
        }

        .auth-header {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .auth-header h1 {
            font-size: 1.9rem;
            font-weight: 600;
            margin-bottom: 0.35rem;
        }

        .auth-subtitle {
            color: #6b7280;
            font-size: 0.95rem;
            margin-bottom: 0;
        }

        .auth-link {
            color: #2563eb;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .auth-note {
            margin-top: 1.25rem;
            color: #475569;
            font-size: 0.9rem;
            text-align: center;
        }

        @media (max-width: 576px) {
            .auth-card {
                padding: 2rem 1.25rem;
            }
        }
    </style>
</head>
<body>
    <div id="app">
        <main class="auth-main">
            @yield('content')
        </main>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --bg-gradient-start: #f0f9ff;
            --bg-gradient-end: #e0f2fe;
            --primary-blue: #0284c7;
            --primary-dark: #0c4a6e;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --glass-bg: rgba(255, 255, 255, 0.7);
            --glass-border: 1px solid rgba(255, 255, 255, 0.8);
            --shadow-soft: 0 10px 40px -10px rgba(14, 165, 233, 0.15);
            --radius-xl: 24px;
        }

        body {
            background: linear-gradient(135deg, var(--bg-gradient-start) 0%, var(--bg-gradient-end) 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Inter, system-ui, sans-serif;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: var(--text-main);
        }

        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: var(--glass-border);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-soft);
            padding: 2rem;
            width: 100%;
            max-width: 450px;
            margin: 2rem;
        }

        .logo-area {
            margin-bottom: 2rem;
            text-align: center;
        }

        /* Global Input Styles for Auth */
        .glass-input {
            background: rgba(255, 255, 255, 0.5);
            border: 1px solid rgba(2, 132, 199, 0.15);
            border-radius: 12px;
            width: 100%;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            color: var(--text-main);
            transition: all 0.3s ease;
        }

        .glass-input:focus {
            outline: none;
            border-color: var(--primary-blue);
            background: rgba(255, 255, 255, 0.8);
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.1);
        }

        /* Global Button Styles for Auth */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue), #0ea5e9);
            color: white;
            border-radius: 50px;
            padding: 0.8rem 2rem;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(2, 132, 199, 0.3);
            border: none;
            cursor: pointer;
            transition: transform 0.2s;
            width: 100%;
            text-align: center;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-size: 0.9rem;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
        }

        label {
            color: var(--text-main);
            font-weight: 600;
            margin-bottom: 0.5rem;
            display: block;
        }
    </style>
</head>

<body>
    <div class="logo-area">
        <a href="/">
            <x-application-logo class="w-20 h-20 fill-current text-sky-600" />
        </a>
    </div>

    <div class="glass-card">
        {{ $slot }}
    </div>
</body>

</html>
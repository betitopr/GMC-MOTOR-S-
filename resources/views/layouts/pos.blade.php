<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', "GMC Motor's — POS")</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700|jetbrains-mono:400,500" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"DM Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace'],
                    },
                    colors: {
                        gmc: {
                            navy: '#0c2340',
                            navyLight: '#153a5c',
                            amber: '#f59e0b',
                            amberDeep: '#d97706',
                        },
                    },
                    boxShadow: {
                        card: '0 1px 3px rgba(12, 35, 64, 0.06), 0 8px 24px rgba(12, 35, 64, 0.06)',
                        dock: '0 -8px 32px rgba(12, 35, 64, 0.08)',
                    },
                },
            },
        };
    </script>
    <style>
        [x-cloak] { display: none !important; }
        html { scroll-behavior: smooth; }
        body { font-feature-settings: "cv02", "cv03", "cv04", "cv11"; }
        ::selection { background-color: rgba(245, 158, 11, 0.35); color: #0c2340; }
        :focus-visible { outline: 2px solid #f59e0b; outline-offset: 2px; }
    </style>
    @stack('head')
</head>
<body class="min-h-dvh bg-gradient-to-b from-slate-50 via-slate-100 to-slate-200/90 font-sans text-slate-900 antialiased">
    @yield('content')
    @stack('scripts')
</body>
</html>

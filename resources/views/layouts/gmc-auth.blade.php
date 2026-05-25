<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.gmc-auth-head')
    <title>@yield('title', "GMC Motor's")</title>
</head>
<body class="gmc-auth-body">
    <div id="gmc-page-root">
        @yield('content')
    </div>
    @stack('scripts')
    @include('partials.gmc-auth-password-toggle')
</body>
</html>

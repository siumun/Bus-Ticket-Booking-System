<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Default Title')</title>

    <!-- Bootstrap (ONLY ONE VERSION) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Your CSS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/myWeb.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">

    @stack('styles')
</head>

<body>

<div id="app">

    <!-- Navigation -->
    @if(optional(auth()->user())->role == 'company')
    @include('company.company-header')
    @else
    @include('navigationbar')
    @endif

    <!-- Content -->
    <main class="container mt-4 mb-5">
        @yield('content')
    </main>

    <!-- Footer -->
    @if(optional(auth()->user())->role == 'company')
    @include('company.company-footer')
    @else
    @include('footer')
    @endif

</div>

<!-- JS (bottom only) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

@stack('scripts')

</body>
</html>

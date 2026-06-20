<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

    <!-- Navigation -->
    @if(optional(auth()->user())->role == 'company')
    @include('company.company-header')
    @else
    @include('navigationbar')
    @endif

    {{-- No container here --}}
    @yield('content')

    <!-- Footer -->
    @if(optional(auth()->user())->role == 'company')
    @include('company.company-footer')
    @else
    @include('footer')
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
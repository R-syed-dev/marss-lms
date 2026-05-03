<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('img/cropped-MARSS-Logo-32x32.jpg') }}">
    <title>@yield('title', 'Marss Volunteer and Training')</title>
    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    {{-- Optional: match Figma primary/secondary colors --}}
    <style>
        :root {
            --volunteer-primary: #0891b2;
            --volunteer-secondary: #3b82f6;
        }
        .bg-volunteer-primary { background-color: var(--volunteer-primary); }
        .bg-volunteer-secondary { background-color: var(--volunteer-secondary); }
        .text-volunteer-primary { color: var(--volunteer-primary); }
        .btn-volunteer-primary { background-color: var(--volunteer-primary); border-color: var(--volunteer-primary); color: #fff; }
        .btn-volunteer-primary:hover { background-color: #0e7490; border-color: #0e7490; color: #fff; }
        .border-volunteer-primary { border-color: var(--volunteer-primary); }
        .bg-volunteer-primary-10 { background-color: rgba(8, 145, 178, 0.1); }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    @include('partials.navbar')

    <main class="flex-grow-1">
        @yield('content')
    </main>

    @include('partials.footer')

    {{-- Bootstrap 5 JS (required for navbar collapse and dropdowns) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    @stack('scripts')
</body>
</html>

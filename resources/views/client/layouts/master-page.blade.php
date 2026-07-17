<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    @if (!empty($company?->favicon))
        <link rel="icon" href="{{ asset('storage/company/favicon/' . $company->favicon) }}">
    @endif
    <link rel="stylesheet" href="{{ asset('template/assets/bootstrap-icons/font/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/storefront.css') }}">
    @yield('header')
</head>
<body>
    <div class="site-shell">
        @include('client.layouts.header')
        <main>
            @yield('content')
        </main>
        @include('client.layouts.footer')
    </div>

    <button class="back-to-top" type="button" aria-label="Lên đầu trang">
        <i class="bi bi-arrow-up-short"></i>
    </button>
    <script src="{{ asset('js/storefront.js') }}"></script>
    @yield('scripts')
</body>
</html>

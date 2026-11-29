<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#064477">
    <link rel="icon" href="{{ asset('images/school-logo.png') }}" type="image/png">
    <link rel="shortcut icon" href="{{ asset('images/school-logo.png') }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('images/school-logo.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'البرلمان الطلابي') - مدرسة البسمة الحديثة</title>
    <link rel="canonical" href="{{ route('home', absolute: true) }}">
    <meta name="description" content="الموقع الرسمي للبرلمان الطلابي في مدرسة البسمة الحديثة">
    <meta property="og:title" content="البرلمان الطلابي - مدرسة البسمة الحديثة">
    <meta property="og:url" content="{{ route('home', absolute: true) }}">
    <meta property="og:type" content="website">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')
</body>



</html>

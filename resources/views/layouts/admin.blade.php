<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#064477">
    <link rel="icon" href="{{ asset('images/school-logo.png') }}" type="image/png">
    <link rel="shortcut icon" href="{{ asset('images/school-logo.png') }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('images/school-logo.png') }}">
    <title>@yield('title','لوحة الإدارة') - البرلمان الطلابي</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <div class="admin-brand">
                <strong>البرلمان الطلابي</strong><span>{{ auth()->user()->isSuperAdmin() ? 'المشرف الرئيسي' : 'مستخدم إدارة' }}</span>
            </div>
            <nav>
                <a href="{{ route('admin.dashboard') }}">لوحة التحكم</a>
                <a href="{{ route('admin.members.index') }}">إدارة الأعضاء</a>
                <a href="{{ route('admin.activities.index') }}">الأنشطة والمبادرات والإنجازات</a>
                <a href="{{ route('admin.complaints.index') }}">الشكاوى والمقترحات</a>
                <a href="{{ route('admin.settings.edit') }}">إدارة الموقع والمحتوى</a>
                <a href="{{ route('parliament.home') }}">عرض الموقع العام</a>
            </nav>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="admin-logout" type="submit">تسجيل الخروج الآمن</button>
            </form>
        </aside>
        <main class="admin-main">
            <header class="admin-header">
                <span>لوحة إدارة مدرسة البسمة الحديثة</span><strong>{{ auth()->user()->name }}</strong>
            </header>
            @yield('content')
        </main>
    </div>
</body>



</html>

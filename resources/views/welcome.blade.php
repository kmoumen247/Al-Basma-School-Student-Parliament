<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>البرلمان الطلابي – مدرسة البسمة</title>
    <link rel="icon" href="{{ asset('images/school-logo.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="welcome-page">
    <main class="welcome-shell">
        <section class="welcome-card">
            <img class="welcome-logo" src="{{ asset('images/school-logo.png') }}" alt="شعار مدرسة البسمة الحديثة">
            <p class="welcome-kicker">مدرسة البسمة الحديثة</p>
            <h1>البرلمان الطلابي – مدرسة البسمة</h1>
            <h2>شاركنا صوتك، وصنع الفرق في مدرستنا</h2>
            <p class="welcome-copy">منصة إلكترونية تمكّن الطلاب من المشاركة في المبادرات والأنشطة، وتقديم الشكاوى والمقترحات، ومتابعة الإنجازات والتواصل مع مجلس البرلمان الطلابي.</p>

            <div class="welcome-actions">
                <a class="welcome-action student-action" href="{{ config('app.student_url') }}/login">
                    <span class="welcome-action-icon">🎓</span>
                    <span><strong>الدخول كطالب</strong><small>تسجيل الدخول أو إنشاء حساب</small></span>
                </a>
                <a class="welcome-action admin-action" href="{{ config('app.admin_url') }}/admin/login">
                    <span class="welcome-action-icon">🛡️</span>
                    <span><strong>الدخول كمشرف</strong><small>لوحة إدارة البرلمان</small></span>
                </a>
            </div>

            <a class="welcome-public-link" href="{{ route('parliament.home') }}">استكشف محتوى البرلمان أولاً ←</a>
        </section>
    </main>
</body>
</html>

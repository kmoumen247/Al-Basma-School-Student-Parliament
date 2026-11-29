<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>دخول الطالب</title>
    <link rel="icon" href="{{ asset('images/school-logo.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-page">
<main class="auth-card">
    <img src="{{ asset('images/school-logo.png') }}" alt="شعار مدرسة البسمة" style="width:180px;margin:auto auto 10px">
    <h1>تسجيل دخول الطالب</h1>
    <p>ادخل إلى لوحة البرلمان الطلابي الخاصة بك.</p>
    @if($errors->any())<div class="error">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
    <form method="POST" action="{{ route('login.store') }}">@csrf
        <div class="field"><label for="email">البريد الإلكتروني</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus></div>
        <div class="field"><label for="password">كلمة المرور</label><input id="password" name="password" type="password" required></div>
        <label class="checkbox"><input type="checkbox" name="remember" value="1"> تذكرني</label>
        <button class="btn btn-primary" type="submit">تسجيل الدخول</button>
    </form>
    <div class="auth-links"><a href="{{ route('register') }}">إنشاء حساب طالب</a><a href="{{ route('password.request') }}">نسيت كلمة المرور؟</a></div>
</main>
</body>
</html>

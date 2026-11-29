<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تسجيل دخول المشرفين</title>
    <link rel="icon" href="{{ asset('images/school-logo.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-page">
<main class="auth-card">
    <img src="{{ asset('images/school-logo.png') }}" alt="شعار مدرسة البسمة" style="width:180px;margin:auto auto 10px">
    <h1>تسجيل دخول المشرفين</h1>
    <p>مرحباً بك في لوحة إدارة البرلمان الطلابي</p>
    @if ($errors->any())
        <div class="error" role="alert">
            @if ($errors->has('email') || $errors->has('password'))
                البريد الإلكتروني أو كلمة المرور غير صحيحة.
            @else
                {{ $errors->first() }}
            @endif
        </div>
    @endif
    <form method="POST" action="{{ route('admin.login.store') }}">
        @csrf
        <div class="field"><label for="email">البريد الإلكتروني</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"></div>
        <div class="field"><label for="password">كلمة المرور</label><input id="password" name="password" type="password" required autocomplete="current-password"><button id="toggle-password" type="button" aria-controls="password" aria-pressed="false">إظهار</button></div>
        <label class="checkbox"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> تذكرني</label>
        <button class="btn btn-primary" type="submit">تسجيل الدخول</button>
    </form>
    <div class="auth-links"><a href="{{ route('welcome') }}">العودة للرئيسية</a><a href="{{ route('password.request') }}">نسيت كلمة المرور؟</a></div>
</main>
<script>
    document.getElementById('toggle-password').addEventListener('click', function () {
        const password = document.getElementById('password');
        const visible = password.type === 'password';
        password.type = visible ? 'text' : 'password';
        this.textContent = visible ? 'إخفاء' : 'إظهار';
        this.setAttribute('aria-pressed', String(visible));
    });
</script>
</body>
</html>

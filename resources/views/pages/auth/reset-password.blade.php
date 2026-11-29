<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تعيين كلمة مرور جديدة</title>
    <link rel="icon" href="{{ asset('images/school-logo.png') }}" type="image/png">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="auth-page">
    <main class="auth-card">
        <img src="{{ asset('images/school-logo.png') }}" alt="شعار المدرسة" style="width:180px;margin:auto auto 10px">
        <h1>تعيين كلمة مرور جديدة</h1>

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ request()->route('token') }}">

            <div class="field">
                <label for="email">البريد الإلكتروني</label>
                <input id="email" name="email" type="email" value="{{ request('email', old('email')) }}" required>
            </div>

            <div class="field">
                <label for="password">كلمة المرور الجديدة</label>
                <input id="password" name="password" type="password" required>
            </div>

            <div class="field">
                <label for="password_confirmation">تأكيد كلمة المرور</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required>
            </div>

            <button class="btn btn-primary" type="submit">حفظ كلمة المرور</button>
        </form>
    </main>
</body>
</html>

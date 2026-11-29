<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>تفعيل البريد الإلكتروني</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="min-height:100vh;background:linear-gradient(135deg,#064477,#0875B5);display:grid;place-items:center;padding:20px">
<main class="card" style="width:min(560px,100%);padding:34px;text-align:center">
    <h1 style="color:#064477;margin:0 0 10px">تفعيل بريدك الإلكتروني</h1>
    <p style="color:#668096">تم ربط رابط التحقق بالبريد: <strong dir="ltr">{{ auth()->user()->email }}</strong></p>
    <p>افتح حساب بريدك الإلكتروني واضغط على رابط التفعيل الموجود في الرسالة.</p>

    @if(session('status') === 'verification-link-sent')
        <div class="success">تم إرسال رابط التحقق إلى بريدك الإلكتروني بنجاح.</div>
    @endif

    @if(session('mail_error'))
        <div class="error" style="background:#fff1f1;border:1px solid #e8a5a5;border-radius:10px;padding:12px;margin:16px 0">
            {{ session('mail_error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div style="background:#E8F4FD;border-radius:12px;padding:16px;margin:18px 0">
        <strong>فحص صيغة حساب Google</strong>
        <button id="checkGoogleEmail" class="btn" style="background:#0875B5;color:white;margin:12px 0 8px;width:100%" type="button">فحص البريد الإلكتروني</button>
        <p id="googleCheckResult" style="font-size:14px"></p>
    </div>

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button class="btn btn-primary" style="width:100%" type="submit">إعادة إرسال رابط التفعيل</button>
    </form>

    <form method="POST" action="{{ route('logout') }}" style="margin-top:10px">
        @csrf
        <button type="submit" style="border:0;background:none;color:#0875B5;font-weight:800;cursor:pointer">تسجيل الخروج</button>
    </form>
</main>

<script>
    document.querySelector('#checkGoogleEmail')?.addEventListener('click', async () => {
        const result = document.querySelector('#googleCheckResult');
        result.textContent = 'جارٍ الفحص...';

        try {
            const response = await fetch(@json(route('email.google-check')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': @json(csrf_token()),
                },
                body: JSON.stringify({email: @json(auth()->user()->email)}),
            });

            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'تعذر فحص البريد الإلكتروني.');
            result.textContent = data.message;
        } catch (error) {
            result.textContent = error.message || 'تعذر إجراء الفحص حالياً.';
        }
    });
</script>



</html></body>

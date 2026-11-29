<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="{{ route('parliament.home') }}" aria-label="الصفحة الرئيسية">
            @if (file_exists(public_path('images/school-logo.png')))
                <img src="{{ asset('images/school-logo.png') }}" alt="شعار مدرسة البسمة الحديثة">
            @endif
            <div><strong>{{ $publicSettings['parliament_name'] ?? 'البرلمان الطلابي' }}</strong><span>{{ $publicSettings['school_name'] ?? 'مدرسة البسمة الحديثة' }}</span></div>
        </a>

        <button class="menu-toggle" type="button" aria-label="فتح القائمة" aria-controls="mainNav" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>

        <nav class="main-nav" id="mainNav" aria-label="القائمة الرئيسية">
            <button class="nav-close" type="button" aria-label="إغلاق القائمة">×</button>
            <a href="{{ route('parliament.home') }}">الرئيسية</a>
            <a href="{{ route('parliament.home') }}#about">عن البرلمان</a>
            <a href="{{ route('members') }}">الأعضاء</a>
            <a href="{{ route('activities') }}">الأنشطة</a>
            <a class="nav-complaint" href="{{ route('complaint.form') }}">تقديم شكوى</a>
            @auth
                <a href="{{ route('profile.edit') }}">الملف الشخصي</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="nav-logout" type="submit">تسجيل الخروج</button>
                </form>
            @endauth
        </nav>
        <button class="nav-backdrop" type="button" aria-label="إغلاق القائمة" tabindex="-1"></button>
        </div>
    </header>

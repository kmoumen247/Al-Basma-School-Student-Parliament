<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            @if (file_exists(public_path('images/school-logo.png')))
                <img src="{{ asset('images/school-logo.png') }}" alt="شعار مدرسة البسمة الحديثة">
            @endif
            <div><strong>{{ $publicSettings['school_name'] ?? 'مدرسة البسمة الحديثة' }}</strong><span>{{ $publicSettings['parliament_name'] ?? 'البرلمان الطلابي' }}</span></div>
        </div>
        <div>
            <h3>روابط سريعة</h3>
            <a href="{{ route('parliament.home') }}">الرئيسية</a>
            <a href="{{ route('members') }}">أعضاء البرلمان</a>
            <a href="{{ route('activities') }}">الأنشطة والأخبار</a>
        </div>
        <div>
            <h3>شاركنا رأيك</h3>
            <a class="footer-complaint" href="{{ route('complaint.form') }}">تقديم شكوى أو اقتراح</a>
            @if (!empty($publicSettings['contact_email']))<a href="mailto:{{ $publicSettings['contact_email'] }}">{{ $publicSettings['contact_email'] }}</a>@endif
            @if (!empty($publicSettings['contact_phone']))<span dir="ltr">{{ $publicSettings['contact_phone'] }}</span>@endif
            @if (!empty($publicSettings['facebook_url']))<a href="{{ $publicSettings['facebook_url'] }}" rel="noopener noreferrer">فيسبوك</a>@endif
            @if (!empty($publicSettings['instagram_url']))<a href="{{ $publicSettings['instagram_url'] }}" rel="noopener noreferrer">إنستغرام</a>@endif
        </div>
    </div>
    <div class="container copyright">© {{ date('Y') }} مدرسة البسمة الحديثة - جميع الحقوق محفوظة</div>
</footer>

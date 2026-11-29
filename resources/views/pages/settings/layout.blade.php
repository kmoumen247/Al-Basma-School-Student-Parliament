<section class="account-profile" dir="rtl">
    <div class="account-profile__inner">
        <header class="account-profile__header">
            <p class="account-profile__eyebrow">إعدادات الحساب</p>
            <h1>إعدادات الحساب</h1>
            <p>إدارة بياناتك الشخصية وحماية حسابك وتفضيلات العرض.</p>
        </header>

        <div class="account-profile__layout">
            <nav class="account-profile__nav" aria-label="إعدادات الحساب">
                <a class="account-profile__nav-link {{ request()->routeIs('profile.edit') ? 'is-active' : '' }}" href="{{ route('profile.edit') }}" wire:navigate @if (request()->routeIs('profile.edit')) aria-current="page" @endif>
                    <flux:icon.user />الملف الشخصي
                </a>
                <a class="account-profile__nav-link {{ request()->routeIs('security.edit') ? 'is-active' : '' }}" href="{{ route('security.edit') }}" wire:navigate @if (request()->routeIs('security.edit')) aria-current="page" @endif>
                    <flux:icon.shield-check />الأمان
                </a>
                <a class="account-profile__nav-link {{ request()->routeIs('appearance.edit') ? 'is-active' : '' }}" href="{{ route('appearance.edit') }}" wire:navigate @if (request()->routeIs('appearance.edit')) aria-current="page" @endif>
                    <flux:icon.swatch />المظهر
                </a>
            </nav>

            <div class="account-profile__content">
                <div class="account-profile__section-heading">
                    <h2>{{ $heading ?? '' }}</h2>
                    <p>{{ $subheading ?? '' }}</p>
                </div>

                <div class="account-profile__slot">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</section>

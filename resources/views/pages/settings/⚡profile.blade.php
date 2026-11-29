<?php

use App\Concerns\ProfileValidationRules;
use App\Http\Middleware\EnsureMailDeliveryConfigured;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('الملف الشخصي')] class extends Component {
    use ProfileValidationRules;

    public string $name = '';
    public string $email = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        if (config('fortify.lowercase_usernames')) {
            $this->email = Str::lower($this->email);
        }

        $validated = $this->validate($this->profileRules($user->id));

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        Flux::toast(variant: 'success', text: 'تم حفظ التعديلات بنجاح.');
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $key = 'profile-verification:'.$user->id;
        if (RateLimiter::tooManyAttempts($key, 6)) {
            Session::flash('mail_error', 'تم تجاوز عدد محاولات الإرسال. يرجى المحاولة لاحقاً.');

            return;
        }

        RateLimiter::hit($key, 60);
        if (! EnsureMailDeliveryConfigured::isAvailable()) {
            Session::flash('mail_error', 'تعذر إرسال البريد حالياً. يرجى التواصل مع الإدارة.');

            return;
        }

        try {
            $user->sendEmailVerificationNotification();
        } catch (\Symfony\Component\Mailer\Exception\TransportExceptionInterface $exception) {
            Session::flash('mail_error', 'تعذر إرسال البريد حالياً. يرجى المحاولة لاحقاً.');

            return;
        }

        Session::flash('status', 'verification-link-sent');
    }

    #[Computed]
    public function hasUnverifiedEmail(): bool
    {
        return Auth::user() instanceof MustVerifyEmail && ! Auth::user()->hasVerifiedEmail();
    }

    #[Computed]
    public function showDeleteUser(): bool
    {
        return ! Auth::user() instanceof MustVerifyEmail
            || (Auth::user() instanceof MustVerifyEmail && Auth::user()->hasVerifiedEmail());
    }
}; ?>

<x-pages::settings.layout heading="الملف الشخصي" subheading="عدّل الاسم والبريد الإلكتروني المرتبطين بحسابك.">
    <form wire:submit="updateProfileInformation" class="admin-panel account-profile__card account-profile__form">
                    <div class="account-profile__field">
                        <label for="profile-name">الاسم الكامل</label>
                        <input id="profile-name" wire:model="name" type="text" required autofocus autocomplete="name">
                        @error('name')
                            <p id="profile-name-error" class="account-profile__error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="account-profile__field">
                        <label for="profile-email">البريد الإلكتروني</label>
                        <input id="profile-email" wire:model="email" type="email" required autocomplete="email" dir="ltr">
                        @error('email')
                            <p id="profile-email-error" class="account-profile__error" role="alert">{{ $message }}</p>
                        @enderror

                        @if ($this->hasUnverifiedEmail)
                            <div class="account-profile__verification">
                                <div>
                                    <strong>لم يتم تأكيد بريدك الإلكتروني بعد.</strong>
                                    <p>يمكنك طلب رابط تفعيل جديد إلى بريدك.</p>
                                </div>
                                <button class="account-profile__resend" type="button" wire:click="resendVerificationNotification">
                                    إعادة إرسال رابط التفعيل
                                </button>

                                @if (session('status') === 'verification-link-sent')
                                    <p class="account-profile__success" role="status">تم إرسال رابط تفعيل جديد إلى بريدك الإلكتروني.</p>
                                @endif
                                @if (session('mail_error'))
                                    <p class="account-profile__error" role="alert">{{ session('mail_error') }}</p>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="account-profile__actions">
                        <button class="btn btn-primary" type="submit" data-test="update-profile-button">حفظ التعديلات</button>
                    </div>
    </form>

    @if ($this->showDeleteUser)
        <livewire:pages::settings.delete-user-form />
    @endif
</x-pages::settings.layout>

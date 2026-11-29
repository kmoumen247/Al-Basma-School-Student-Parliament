<?php

use Livewire\Component;
use Livewire\Attributes\Title;

new #[Title('إعدادات المظهر')] class extends Component {
    //
}; ?>

<section class="w-full">
    <x-pages::settings.layout heading="المظهر" subheading="اختر وضع العرض المناسب؛ يُحفظ اختيارك تلقائياً على هذا الجهاز.">
        <div class="admin-panel account-profile__card account-profile__appearance">
            <flux:radio.group x-data variant="segmented" x-model="$flux.appearance" aria-label="وضع العرض">
                <flux:radio value="light" icon="sun">فاتح</flux:radio>
                <flux:radio value="dark" icon="moon">داكن</flux:radio>
                <flux:radio value="system" icon="computer-desktop">حسب الجهاز</flux:radio>
            </flux:radio.group>
        </div>
    </x-pages::settings.layout>
</section>

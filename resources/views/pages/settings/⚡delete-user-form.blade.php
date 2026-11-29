<?php

use Livewire\Component;

new class extends Component {}; ?>

<section class="admin-panel account-profile__card account-profile__delete">
    <div>
        <flux:heading class="!text-[#8f3428]">حذف الحساب</flux:heading>
        <flux:subheading class="mt-1 !text-[#795d58]">سيؤدي حذف الحساب إلى إزالة بياناته نهائياً.</flux:subheading>
    </div>

    <flux:modal.trigger name="confirm-user-deletion">
        <flux:button variant="danger" data-test="delete-user-button">
            حذف الحساب
        </flux:button>
    </flux:modal.trigger>

    <livewire:pages::settings.delete-user-modal />
</section>

<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

#[Signature('app:create-super-admin')]
#[Description('Create or update the principal super administrator securely')]
class CreateSuperAdmin extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = $this->ask('اسم المشرف الرئيسي');
        $email = $this->ask('البريد الإلكتروني للمشرف');
        $password = $this->secret('كلمة المرور (لن تظهر أثناء الكتابة)');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ], [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', Password::min(12)->mixedCase()->letters()->numbers()->symbols()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }
        $existing = User::where('email', strtolower($email))->first();
        if ($existing && ! $this->confirm('الحساب موجود. هل تريد تحديث بياناته ومنحه صلاحية المشرف الرئيسي؟')) {
            $this->info('لم يتم تعديل الحساب.');

            return self::FAILURE;
        }

        $user = $existing ?? new User;
        $user->forceFill([
            'name' => $name,
            'email' => strtolower($email),
            'password' => Hash::make($password),
            'role' => 'super_admin',
            'email_verified_at' => now(),
        ])->save();

        $this->info($existing ? 'تم تحديث حساب المشرف الرئيسي بنجاح.' : 'تم إنشاء حساب المشرف الرئيسي بنجاح.');

        return self::SUCCESS;
    }
}

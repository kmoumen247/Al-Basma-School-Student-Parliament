<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Complaint;
use App\Models\ParliamentMember;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'مدير النظام التجريبي',
            'email' => 'admin@albasma.local',
            'role' => 'admin',
        ]);

        $members = [
            ['name' => 'طالب تجريبي 1', 'grade' => 'الصف العاشر', 'position' => 'رئيس البرلمان'],
            ['name' => 'طالب تجريبي 2', 'grade' => 'الصف التاسع', 'position' => 'نائب الرئيس'],
            ['name' => 'طالب تجريبي 3', 'grade' => 'الصف الثامن', 'position' => 'أمين السر'],
            ['name' => 'طالب تجريبي 4', 'grade' => 'الصف السابع', 'position' => 'مسؤول الأنشطة'],
        ];
        foreach ($members as $member) {
            ParliamentMember::create([...$member, 'is_featured' => true]);
        }

        Activity::create([
            'title' => 'حملة نظافة المدرسة',
            'category' => 'مبادرات',
            'description' => 'بيانات تجريبية: مبادرة مدرسية لتعزيز روح النظافة والعمل الجماعي في أرجاء المدرسة.',
            'activity_date' => now()->toDateString(),
            'is_featured' => true,
            'is_published' => true,
        ]);
        Activity::create([
            'title' => 'مسابقة أفكار تطوير المدرسة',
            'category' => 'فعاليات',
            'description' => 'بيانات تجريبية: فعالية تشجع الطلاب على تقديم أفكار مبتكرة لتحسين بيئة التعلم.',
            'activity_date' => now()->subDays(3)->toDateString(),
            'is_featured' => false,
            'is_published' => true,
        ]);

        Complaint::create([
            'name' => null,
            'grade' => 'الصف الثامن',
            'type' => 'اقتراح',
            'details' => 'بيانات تجريبية توضيحية ولا تمثل شكوى حقيقية من طالب.',
            'is_anonymous' => true,
            'status' => 'جديدة',
        ]);
    }
}

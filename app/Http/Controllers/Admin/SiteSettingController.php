<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SiteSettingController extends Controller
{
    public function edit(): View
    {
        $keys = [
            'school_name', 'parliament_name', 'hero_title', 'hero_subtitle', 'hero_description',
            'about_title', 'about_description', 'vision', 'mission', 'values',
            'contact_email', 'contact_phone', 'facebook_url', 'instagram_url',
        ];
        $settings = collect($keys)->mapWithKeys(fn (string $key) => [$key => SiteSetting::getValue($key, '')]);

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'school_name' => ['nullable', 'string', 'max:150'],
            'parliament_name' => ['nullable', 'string', 'max:150'],
            'hero_title' => ['nullable', 'string', 'max:150'],
            'hero_subtitle' => ['nullable', 'string', 'max:150'],
            'hero_description' => ['nullable', 'string', 'max:1000'],
            'about_title' => ['nullable', 'string', 'max:200'],
            'about_description' => ['nullable', 'string', 'max:2000'],
            'vision' => ['nullable', 'string', 'max:1000'],
            'mission' => ['nullable', 'string', 'max:1000'],
            'values' => ['nullable', 'string', 'max:1000'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'facebook_url' => ['nullable', 'url:http,https', 'max:255'],
            'instagram_url' => ['nullable', 'url:http,https', 'max:255'],
        ]);

        foreach ($data as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return back()->with('success', 'تم حفظ إعدادات الموقع بنجاح.');
    }
}

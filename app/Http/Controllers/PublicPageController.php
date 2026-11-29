<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Complaint;
use App\Models\ParliamentMember;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PublicPageController extends Controller
{
    public function home(): View
    {
        $settings = collect([
            'school_name', 'parliament_name', 'hero_title', 'hero_subtitle', 'hero_description',
            'about_title', 'about_description', 'vision', 'mission', 'values',
        ])->mapWithKeys(fn (string $key) => [$key => SiteSetting::getValue($key)]);

        return view('pages.home', [
            'members' => ParliamentMember::where('is_featured', true)->latest()->take(4)->get(),
            'activities' => Activity::where('is_published', true)->latest('activity_date')->take(3)->get(),
            'settings' => $settings,
        ]);
    }

    public function members(): View
    {
        return view('pages.members', ['members' => ParliamentMember::latest()->get()]);
    }

    public function activities(): View
    {
        return view('pages.activities', [
            'featured' => Activity::where('is_published', true)->where('is_featured', true)->latest('activity_date')->first(),
            'activities' => Activity::where('is_published', true)->latest('activity_date')->get(),
        ]);
    }

    public function activity(Activity $activity): View
    {
        abort_unless($activity->is_published, 404);

        return view('pages.activity', compact('activity'));
    }

    public function complaintForm(): View
    {
        return view('pages.complaint');
    }

    public function storeComplaint(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:100'],
            'grade' => ['nullable', 'in:الصف العاشر,الصف التاسع,الصف الثامن,الصف السابع,الحادي عشر علمي,الحادي عشر أدبي,التوجيهي علمي'],
            'type' => ['required', 'in:شكوى,اقتراح,ملاحظة,فكرة لتطوير المدرسة'],
            'details' => ['required', 'string', 'min:10', 'max:5000'],
            'is_anonymous' => ['sometimes', 'accepted'],
        ]);

        $anonymous = $request->boolean('is_anonymous');

        Complaint::create([
            'name' => $anonymous ? null : ($validated['name'] ?? null),
            'grade' => $validated['grade'] ?? null,
            'type' => $validated['type'],
            'details' => $validated['details'],
            'is_anonymous' => $anonymous,
            'status' => 'جديدة',
        ]);

        return back()->with('success', 'تم إرسال رسالتك بنجاح، شكراً لمشاركتك في تحسين مدرستك.');
    }
}

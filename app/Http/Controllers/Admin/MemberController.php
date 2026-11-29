<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ParliamentMember;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    private const GRADES = [
        'الصف العاشر',
        'الصف التاسع',
        'الصف الثامن',
        'الصف السابع',
        'الحادي عشر علمي',
        'الحادي عشر أدبي',
        'التوجيهي علمي',
    ];

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.members.index', [
            'members' => ParliamentMember::latest()->paginate(20),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.members.form', [
            'member' => new ParliamentMember,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'grade' => ['required', Rule::in(self::GRADES)],
            'position' => ['required', 'in:رئيس البرلمان,نائب الرئيس,أمين السر,مسؤول الأنشطة,عضو'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_featured' => ['sometimes', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('members', 'public');
        }

        $data['is_featured'] = $request->boolean('is_featured');
        ParliamentMember::create($data);

        return redirect()->route('admin.members.index')
            ->with('success', 'تم إضافة العضو بنجاح.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ParliamentMember $member): View
    {
        return view('admin.members.form', compact('member'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ParliamentMember $member): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'grade' => ['required', Rule::in(self::GRADES)],
            'position' => ['required', 'in:رئيس البرلمان,نائب الرئيس,أمين السر,مسؤول الأنشطة,عضو'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_featured' => ['sometimes', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            if ($member->image) {
                Storage::disk('public')->delete($member->image);
            }

            $data['image'] = $request->file('image')->store('members', 'public');
        }

        $data['is_featured'] = $request->boolean('is_featured');
        $member->update($data);

        return redirect()->route('admin.members.index')
            ->with('success', 'تم تعديل بيانات العضو بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ParliamentMember $member): RedirectResponse
    {
        if ($member->image) {
            Storage::disk('public')->delete($member->image);
        }

        $member->delete();

        return back()->with('success', 'تم حذف العضو بنجاح.');
    }
}

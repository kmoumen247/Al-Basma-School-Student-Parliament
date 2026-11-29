<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Complaint;
use App\Models\ParliamentMember;
use Illuminate\Contracts\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'membersCount' => ParliamentMember::count(),
            'activitiesCount' => Activity::where('is_published', true)->count(),
            'initiativesCount' => Activity::where('is_published', true)->where('category', 'مبادرات')->count(),
            'achievementsCount' => Activity::where('is_published', true)->where('category', 'إنجازات')->count(),
            'complaintsCount' => Complaint::count(),
            'newComplaintsCount' => Complaint::where('status', 'جديدة')->count(),
            'resolvedComplaintsCount' => Complaint::where('status', 'تم الحل')->count(),
            'latestComplaints' => Complaint::latest()->take(5)->get(),
        ]);
    }
}

@extends('layouts.admin')
@section('title','الشكاوى والمقترحات')
@section('content')
<h1>الشكاوى والمقترحات</h1>
<form class="filters-panel" method="GET" action="{{ route('admin.complaints.index') }}">
    <div class="field">
        <label>البحث</label>
        <input type="search" name="search" value="{{ request('search') }}" placeholder="بحث في التفاصيل أو الاسم">
    </div>
    <div class="field">
        <label>النوع</label>
        <select name="type">
            <option value="">الكل</option>
            @foreach(['شكوى','اقتراح','ملاحظة','فكرة لتطوير المدرسة'] as $type)
                <option @selected(request('type')==$type)>{{ $type }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label>الصف</label>
        <select name="grade">
            <option value="">الكل</option>
            @foreach(['الصف العاشر','الصف التاسع','الصف الثامن','الصف السابع','الحادي عشر علمي','الحادي عشر أدبي','التوجيهي علمي'] as $grade)
                <option @selected(request('grade')==$grade)>{{ $grade }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label>الحالة</label>
        <select name="status">
            <option value="">الكل</option>
            @foreach(['جديدة','قيد المراجعة','قيد المعالجة','تم الحل'] as $status)
                <option @selected(request('status')==$status)>{{ $status }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label>التاريخ</label>
        <input type="date" name="date" value="{{ request('date') }}">
    </div>
    <button class="btn" style="background:var(--blue);color:white" type="submit">تصفية</button>
    <a class="btn" style="background:#eef4f8;color:var(--dark)" href="{{ route('admin.complaints.index') }}">مسح</a>
</form>
<div class="table-wrap admin-panel">
    <table class="admin-table">
        <thead>
            <tr>
                <th>النوع</th>
                <th>المرسل</th>
                <th>الصف</th>
                <th>الحالة</th>
                <th>التاريخ</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($complaints as $complaint)
                <tr>
                    <td>{{ $complaint->type }}</td>
                    <td>{{ $complaint->is_anonymous?'مجهول':($complaint->name?:'بدون اسم') }}</td>
                    <td>{{ $complaint->grade ?: 'غير محدد' }}</td>
                    <td><span class="status">{{ $complaint->status }}</span></td>
                    <td>{{ $complaint->created_at->translatedFormat('d M Y') }}</td>
                    <td><a class="table-action" href="{{ route('admin.complaints.show',$complaint) }}">عرض التفاصيل</a></td>
                </tr>
            @empty
                <tr><td colspan="6">لا توجد رسائل مطابقة.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $complaints->links() }}
@endsection

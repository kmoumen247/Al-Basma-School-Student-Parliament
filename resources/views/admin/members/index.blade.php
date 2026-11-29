@extends('layouts.admin')
@section('title','إدارة الأعضاء')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center"><h1>إدارة الأعضاء</h1><a class="btn btn-primary" href="{{ route('admin.members.create') }}">إضافة عضو</a></div>@if(session('success'))<div class="success">{{ session('success') }}</div>@endif
<div class="table-wrap"><table class="admin-table"><thead><tr><th>الاسم</th><th>الصف</th><th>المنصب</th><th>الإجراءات</th></tr></thead><tbody>@forelse($members as $member)<tr><td>{{ $member->name }}</td><td>{{ $member->grade }}</td><td>{{ $member->position }}</td><td><a style="color:var(--blue);font-weight:800" href="{{ route('admin.members.edit',$member) }}">تعديل</a><form style="display:inline" method="POST" action="{{ route('admin.members.destroy',$member) }}" onsubmit="return confirm('هل تريد حذف هذا العضو؟')">@csrf @method('DELETE')<button style="border:0;background:none;color:#c62828;margin-right:12px;cursor:pointer" type="submit">حذف</button></form></td></tr>@empty<tr><td colspan="4">لا يوجد أعضاء.</td></tr>@endforelse</tbody></table></div>{{ $members->links() }}
@endsection

@extends('layouts.admin')
@section('title','تفاصيل الرسالة')
@section('content')
<h1>تفاصيل الرسالة</h1>@if(session('success'))<div class="success">{{ session('success') }}</div>@endif
<article class="card" style="padding:28px"><p><strong>نوع الرسالة:</strong> {{ $complaint->type }}</p><p><strong>المرسل:</strong> {{ $complaint->is_anonymous?'مجهول':($complaint->name?:'لم يكتب اسماً') }}</p><p><strong>الصف:</strong> {{ $complaint->grade ?: 'غير محدد' }}</p><p><strong>الإرسال مجهول:</strong> {{ $complaint->is_anonymous?'نعم':'لا' }}</p><p><strong>تاريخ الإرسال:</strong> {{ $complaint->created_at->translatedFormat('d M Y - H:i') }}</p><hr><p style="white-space:pre-line">{{ $complaint->details }}</p></article>
<form class="admin-form" style="margin-top:20px" method="POST" action="{{ route('admin.complaints.status',$complaint) }}">@csrf @method('PATCH')<div class="field"><label>حالة المعالجة</label><select name="status">@foreach(['جديدة','قيد المراجعة','قيد المعالجة','تم الحل'] as $status)<option @selected($complaint->status==$status)>{{ $status }}</option>@endforeach</select></div><button class="btn btn-primary" type="submit" style="margin-top:16px">تحديث الحالة</button></form>
@endsection

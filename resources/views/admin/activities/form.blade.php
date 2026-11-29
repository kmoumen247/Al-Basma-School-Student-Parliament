@extends('layouts.admin')
@section('title',$activity->exists?'تعديل نشاط':'إضافة نشاط')
@section('content')
<h1>{{ $activity->exists?'تعديل منشور':'إضافة منشور جديد' }}</h1>
<form class="admin-form" method="POST" action="{{ $activity->exists ? route('admin.activities.update',$activity) : route('admin.activities.store') }}" enctype="multipart/form-data">@csrf @if($activity->exists)@method('PUT')@endif
@if($errors->any())<div class="error">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
<div class="field"><label>عنوان المنشور</label><input name="title" value="{{ old('title',$activity->title) }}" required></div>
<div class="form-grid" style="margin-top:16px"><div class="field"><label>التصنيف</label><select name="category" required>@foreach(['فعاليات','مبادرات','إنجازات','اجتماعات','أخبار'] as $category)<option @selected(old('category',$activity->category)===$category)>{{ $category }}</option>@endforeach</select></div><div class="field"><label>تاريخ النشاط أو الإنجاز</label><input type="date" name="activity_date" value="{{ old('activity_date',$activity->activity_date?->toDateString()) }}" required></div></div>
<div class="field" style="margin-top:16px"><label>الوصف التفصيلي</label><textarea name="description" required>{{ old('description',$activity->description) }}</textarea></div><div class="field" style="margin-top:16px"><label>صورة المنشور</label><input type="file" name="image" accept="image/jpeg,image/png,image/webp"></div>
<label class="checkbox"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured',$activity->is_featured))><span>منشور مميز</span></label><label class="checkbox"><input type="checkbox" name="is_published" value="1" @checked(old('is_published',$activity->exists?$activity->is_published:true))><span>نشر المنشور</span></label>
<button class="btn btn-primary" type="submit">حفظ المنشور</button></form>
@endsection

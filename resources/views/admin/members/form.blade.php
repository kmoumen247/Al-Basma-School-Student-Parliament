@extends('layouts.admin')
@section('title',$member->exists?'تعديل عضو':'إضافة عضو')
@section('content')
<h1>{{ $member->exists?'تعديل بيانات عضو':'إضافة عضو جديد' }}</h1>
<form class="admin-form" method="POST" action="{{ $member->exists ? route('admin.members.update',$member) : route('admin.members.store') }}" enctype="multipart/form-data">@csrf @if($member->exists)@method('PUT')@endif
@if($errors->any())<div class="error">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
<div class="field"><label>اسم الطالب</label><input name="name" value="{{ old('name',$member->name) }}" required></div>
<div class="form-grid" style="margin-top:16px"><div class="field"><label>الصف</label><select name="grade" required>@foreach(['الصف العاشر','الصف التاسع','الصف الثامن','الصف السابع','الحادي عشر علمي','الحادي عشر أدبي','التوجيهي علمي'] as $grade)<option @selected(old('grade',$member->grade)===$grade)>{{ $grade }}</option>@endforeach</select></div><div class="field"><label>المنصب</label><select name="position" required>@foreach(['رئيس البرلمان','نائب الرئيس','أمين السر','مسؤول الأنشطة','عضو'] as $position)<option @selected(old('position',$member->position)===$position)>{{ $position }}</option>@endforeach</select></div></div>
<div class="field" style="margin-top:16px"><label>صورة الطالب</label><input type="file" name="image" accept="image/jpeg,image/png,image/webp"></div>
<label class="checkbox"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured',$member->is_featured))><span>عرض في الصفحة الرئيسية</span></label>
<button class="btn btn-primary" type="submit">حفظ البيانات</button></form>
@endsection

@extends('layouts.public')
@section('title',$activity->title)
@section('content')
<section class="page-head"><span class="tag">{{ $activity->category }}</span><h1 style="margin-top:10px">{{ $activity->title }}</h1><p>تاريخ النشاط: {{ $activity->activity_date->translatedFormat('d M Y') }}</p></section>
<section class="section"><div class="container" style="max-width:900px">@if($activity->image)<img src="{{ asset('storage/'.$activity->image) }}" alt="{{ $activity->title }}" style="width:100%;max-height:480px;object-fit:cover;border-radius:18px;box-shadow:var(--shadow);margin-bottom:30px">@endif<article class="card" style="padding:32px"><p style="white-space:pre-line;font-size:18px">{{ $activity->description }}</p></article></div></section>
@endsection

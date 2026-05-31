@extends('layouts.app')
@section('title','اشتراك جديد')
@section('page-title','إنشاء اشتراك')

@section('content')
<div class="breadcrumb">
  <a href="{{ route('manager.subscriptions.index') }}">الاشتراكات</a>
  <span class="breadcrumb-sep">›</span>
  <span class="breadcrumb-current">اشتراك جديد</span>
</div>

<div style="max-width:800px">
<form method="POST" action="{{ route('manager.subscriptions.store') }}">
  @csrf
  @include('manager.subscriptions._form')
  <div class="form-actions" style="margin-top:8px">
    <button type="submit" class="btn btn-primary btn-lg">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z"/></svg>
      إنشاء الاشتراك
    </button>
    <a href="{{ route('manager.subscriptions.index') }}" class="btn btn-secondary btn-lg">إلغاء</a>
  </div>
</form>
</div>
@endsection

@extends('layouts.app')
@section('title','تعديل الاشتراك')
@section('page-title','تعديل الاشتراك')

@section('content')
<div class="breadcrumb">
  <a href="{{ route('manager.subscriptions.index') }}">الاشتراكات</a>
  <span class="breadcrumb-sep">›</span>
  <a href="{{ route('manager.subscriptions.show', $subscription) }}">{{ Str::limit($subscription->service_name,30) }}</a>
  <span class="breadcrumb-sep">›</span>
  <span class="breadcrumb-current">تعديل</span>
</div>

<div style="max-width:800px">
<form method="POST" action="{{ route('manager.subscriptions.update', $subscription) }}">
  @csrf @method('PUT')
  @include('manager.subscriptions._form')
  <div class="form-actions" style="margin-top:8px">
    <button type="submit" class="btn btn-primary btn-lg">حفظ التغييرات</button>
    <a href="{{ route('manager.subscriptions.show', $subscription) }}" class="btn btn-secondary btn-lg">إلغاء</a>
  </div>
</form>
</div>
@endsection

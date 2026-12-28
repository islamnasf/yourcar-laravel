@extends('layouts.admin')
@section('title', 'العملاء')

@section('content')
<h1>العملاء</h1>
<div class="card">
  <div class="tbl-wrap">
    <table>
      <thead><tr><th>الاسم</th><th>الموبايل</th><th>الحالة</th><th>عدد الرحلات</th><th>إجمالي المصروف</th><th>تاريخ التسجيل</th></tr></thead>
      <tbody>
      @forelse($riders as $rider)
        <tr>
          <td>{{ $rider->name }}</td>
          <td class="copy">{{ $rider->phone }}</td>
          <td>@include('admin.partials.status', ['status' => $rider->status])</td>
          <td>{{ $rider->rides_as_rider_count }}</td>
          <td>{{ \App\Support\Money::fmt($rider->spent) }}</td>
          <td class="sm mut">{{ $rider->created_at?->format('d/m/Y') }}</td>
        </tr>
      @empty
        <tr><td colspan="6" class="empty">مفيش عملاء مسجلين</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

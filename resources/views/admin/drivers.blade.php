@extends('layouts.admin')
@section('title', 'السواقين')

@section('content')
<h1>السواقين</h1>
<p class="sm mut">السواق الجديد بيسجل من التطبيق وبيفضل «مستني موافقة» لحد ما توافق من هنا.</p>

<div class="card">
  <div class="tbl-wrap">
    <table>
      <thead><tr><th>الاسم</th><th>الموبايل</th><th>العربية</th><th>الحالة</th><th>متاح</th><th>رحلات</th><th>عمولة مستحقة</th><th>إجراء</th></tr></thead>
      <tbody>
      @forelse($drivers as $driver)
        @php($stats = $driver->driverStats())
        <tr>
          <td>{{ $driver->name }}</td>
          <td class="copy">{{ $driver->phone }}</td>
          <td class="sm">{{ $driver->car_model }} · {{ $driver->car_plate }}@if($driver->car_color) · {{ $driver->car_color }}@endif</td>
          <td>@include('admin.partials.status', ['status' => $driver->status])</td>
          <td>{{ $driver->online ? 'أيوه' : 'لأ' }}</td>
          <td>{{ $stats['completed'] }}</td>
          <td>{{ \App\Support\Money::fmt($stats['owed']) }}</td>
          <td>
            <div class="row" style="gap:6px">
              @if($driver->status !== 'active')
                <form method="POST" action="{{ route('admin.drivers.update', ['user' => $driver->id, 'action' => 'approve']) }}">@csrf<button class="btn-g btn-sm">موافقة</button></form>
              @else
                <form method="POST" action="{{ route('admin.drivers.update', ['user' => $driver->id, 'action' => 'suspend']) }}">@csrf<button class="btn-r btn-sm">إيقاف</button></form>
              @endif
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="8" class="empty">مفيش سواقين مسجلين</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

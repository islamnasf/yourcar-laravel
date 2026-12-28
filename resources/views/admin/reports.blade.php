@extends('layouts.admin')
@section('title', 'التقارير')

@section('content')
<h1>التقارير</h1>

<form method="GET" action="{{ route('admin.reports') }}" class="card">
  <div class="row wrap" style="align-items:flex-end">
    <div style="min-width:170px"><label>من تاريخ</label><input type="date" name="from" value="{{ $from->toDateString() }}"></div>
    <div style="min-width:170px"><label>إلى تاريخ</label><input type="date" name="to" value="{{ $to->toDateString() }}"></div>
    <button class="btn btn-p" type="submit">اعرض</button>
  </div>
</form>

<div class="grid g4">
  <div class="stat"><div class="n">{{ $count }}</div><div class="l">رحلات في الفترة</div></div>
  <div class="stat"><div class="n">{{ $completed }}</div><div class="l">مكتملة</div></div>
  <div class="stat"><div class="n">{{ $cancelled }}</div><div class="l">ملغية</div></div>
  <div class="stat"><div class="n">{{ $freeRides }}</div><div class="l">مشاوير ببلاش</div></div>
</div>

<div class="grid g2" style="margin-top:12px">
  <div class="stat"><div class="n">{{ \App\Support\Money::fmt($gross) }}</div><div class="l">إجمالي الأجرة</div></div>
  <div class="stat"><div class="n">{{ \App\Support\Money::fmt($commission) }}</div><div class="l">إجمالي العمولة</div></div>
</div>

<div class="card" style="margin-top:14px">
  <h3>الأداء حسب السواق</h3>
  <div class="tbl-wrap">
    <table>
      <thead><tr><th>السواق</th><th>رحلات مكتملة</th><th>إجمالي الأجرة</th><th>العمولة</th><th>مشاوير ببلاش</th></tr></thead>
      <tbody>
      @forelse($byDriver as $row)
        <tr>
          <td>{{ $row['name'] }}</td>
          <td>{{ $row['rides'] }}</td>
          <td>{{ \App\Support\Money::fmt($row['gross']) }}</td>
          <td>{{ \App\Support\Money::fmt($row['commission']) }}</td>
          <td>{{ $row['free'] }}</td>
        </tr>
      @empty
        <tr><td colspan="5" class="empty">مفيش بيانات في الفترة دي</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

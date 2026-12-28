@extends('layouts.admin')
@section('title', 'نظرة عامة')

@section('content')
<h1>نظرة عامة</h1>

<div class="grid g4">
  <div class="stat"><div class="n">{{ number_format($totals['rides']) }}</div><div class="l">إجمالي الرحلات</div></div>
  <div class="stat"><div class="n">{{ number_format($totals['ridesToday']) }}</div><div class="l">رحلات النهارده</div></div>
  <div class="stat"><div class="n">{{ number_format($totals['active']) }}</div><div class="l">رحلات شغالة الآن</div></div>
  <div class="stat"><div class="n">{{ number_format($totals['driversOnline']) }}</div><div class="l">سواقين متاحين</div></div>
</div>

<div class="grid g4" style="margin-top:12px">
  <div class="stat"><div class="n">{{ \App\Support\Money::fmt($totals['gross']) }}</div><div class="l">إجمالي الأجرة (مكتملة)</div></div>
  <div class="stat"><div class="n">{{ \App\Support\Money::fmt($totals['commission']) }}</div><div class="l">عمولة Your Car</div></div>
  <div class="stat"><div class="n">{{ \App\Support\Money::fmt($totals['collected']) }}</div><div class="l">محصّل من السواقين</div></div>
  <div class="stat"><div class="n">{{ \App\Support\Money::fmt($totals['outstanding']) }}</div><div class="l">متأخرات لسه</div></div>
</div>

<div class="grid g2" style="margin-top:14px">
  <div class="card">
    <h3>آخر ٧ أيام</h3>
    @php($max = max(1, collect($totals['days'])->max('revenue')))
    <div class="chart">
      @foreach($totals['days'] as $day)
        <div class="bar" title="{{ $day['date'] }} — {{ $day['rides'] }} رحلة">
          <div class="fill" style="height:{{ max(4, (int) round($day['revenue'] / $max * 120)) }}px"></div>
          <div class="lbl">{{ $day['label'] }}</div>
        </div>
      @endforeach
    </div>
    <div class="xs mut" style="margin-top:8px">ارتفاع العمود = إجمالي أجرة الرحلات المكتملة في اليوم.</div>
  </div>

  <div class="card">
    <h3>الحالة</h3>
    <div class="row between sm" style="margin-bottom:8px"><span class="mut">سواقين</span><b>{{ $totals['drivers'] }}</b></div>
    <div class="row between sm" style="margin-bottom:8px"><span class="mut">سواقين مستنيين موافقة</span><b style="color:var(--acc)">{{ $totals['driversPending'] }}</b></div>
    <div class="row between sm" style="margin-bottom:8px"><span class="mut">عملاء</span><b>{{ $totals['riders'] }}</b></div>
    <div class="row between sm" style="margin-bottom:8px"><span class="mut">رحلات مكتملة</span><b>{{ $totals['completed'] }}</b></div>
    <div class="row between sm"><span class="mut">متوسط الأجرة</span><b>{{ \App\Support\Money::fmt($totals['avgFare']) }}</b></div>
    @if($totals['driversPending'] > 0)
      <div style="margin-top:12px"><a class="btn btn-p btn-sm" href="{{ route('admin.drivers') }}">راجع طلبات السواقين</a></div>
    @endif
  </div>
</div>

<div class="card">
  <h3>آخر الرحلات</h3>
  <div class="tbl-wrap">
    <table>
      <thead><tr><th>الكود</th><th>العميل</th><th>السواق</th><th>من</th><th>إلى</th><th>الأجرة</th><th>الحالة</th><th>الوقت</th></tr></thead>
      <tbody>
      @forelse($recent as $ride)
        <tr>
          <td class="copy">{{ $ride->code }}</td>
          <td>{{ $ride->rider?->name ?? '-' }}</td>
          <td>{{ $ride->driver?->name ?? '—' }}</td>
          <td>{{ $ride->from_label ?: '-' }}</td>
          <td>{{ $ride->to_label ?: '-' }}</td>
          <td>{{ \App\Support\Money::fmt($ride->total) }}</td>
          <td>@include('admin.partials.status', ['status' => $ride->status])</td>
          <td class="sm mut">{{ $ride->created_at?->format('d/m H:i') }}</td>
        </tr>
      @empty
        <tr><td colspan="8" class="empty">مفيش رحلات لسه</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

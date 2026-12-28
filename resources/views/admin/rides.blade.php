@extends('layouts.admin')
@section('title', 'الرحلات')

@section('content')
<h1>الرحلات</h1>

<div class="tabs">
  <a class="pill {{ $status === '' ? 'on' : '' }}" href="{{ route('admin.rides') }}">الكل</a>
  @foreach(['requested' => 'جاري البحث', 'accepted' => 'في الطريق', 'arrived' => 'وصل', 'started' => 'بدأت', 'completed' => 'مكتملة', 'cancelled' => 'ملغية'] as $key => $label)
    <a class="pill {{ $status === $key ? 'on' : '' }}" href="{{ route('admin.rides', ['status' => $key]) }}">{{ $label }}</a>
  @endforeach
</div>

<div class="card">
  <div class="tbl-wrap">
    <table>
      <thead><tr><th>الكود</th><th>العميل</th><th>موبايل العميل</th><th>السواق</th><th>من</th><th>إلى</th><th>كم</th><th>الأجرة</th><th>العمولة</th><th>الدفع</th><th>الحالة</th><th>الوقت</th></tr></thead>
      <tbody>
      @forelse($rides as $ride)
        <tr>
          <td class="copy">{{ $ride->code }}</td>
          <td>{{ $ride->rider?->name ?? '-' }}</td>
          <td class="copy sm">{{ $ride->rider?->phone ?? '-' }}</td>
          <td>{{ $ride->driver?->name ?? '—' }}</td>
          <td class="sm">{{ $ride->from_label ?: '-' }}</td>
          <td class="sm">{{ $ride->to_label ?: '-' }}</td>
          <td>{{ \App\Support\Money::num($ride->distance_km) }}</td>
          <td>{{ \App\Support\Money::fmt($ride->fare) }}</td>
          <td>{{ $ride->free_ride ? 'ببلاش 🎁' : \App\Support\Money::fmt($ride->commission) }}</td>
          <td class="sm">{{ $ride->pay_method === 'instapay' ? 'إنستاباي' : 'كاش' }}</td>
          <td>@include('admin.partials.status', ['status' => $ride->status])</td>
          <td class="sm mut">{{ $ride->created_at?->format('d/m H:i') }}</td>
        </tr>
      @empty
        <tr><td colspan="12" class="empty">مفيش رحلات</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  <div style="margin-top:14px">{{ $rides->links() }}</div>
</div>
@endsection

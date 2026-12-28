@extends('layouts.admin')
@section('title', 'التحويلات')

@section('content')
<h1>تحويلات عمولة السواقين</h1>
<p class="sm mut">السواق بيحوّل على إنستاباي أو فودافون كاش ويبعت طلب تأكيد من التطبيق. أكد التحويل هنا عشان يخصم من المستحق عليه.</p>

<div class="card">
  <div class="tbl-wrap">
    <table>
      <thead><tr><th>الكود</th><th>السواق</th><th>الموبايل</th><th>المبلغ</th><th>الطريقة</th><th>رقم العملية</th><th>الحالة</th><th>التاريخ</th><th>إجراء</th></tr></thead>
      <tbody>
      @forelse($settlements as $settlement)
        <tr>
          <td class="copy">{{ $settlement->code }}</td>
          <td>{{ $settlement->driver?->name ?? '-' }}</td>
          <td class="copy sm">{{ $settlement->driver?->phone ?? '-' }}</td>
          <td>{{ \App\Support\Money::fmt($settlement->amount) }}</td>
          <td class="sm">{{ $settlement->method === 'instapay' ? 'إنستاباي' : 'فودافون كاش' }}</td>
          <td class="sm">{{ $settlement->reference ?: '—' }}</td>
          <td>@include('admin.partials.status', ['status' => $settlement->status])</td>
          <td class="sm mut">{{ $settlement->created_at?->format('d/m H:i') }}</td>
          <td>
            @if($settlement->status === 'pending')
              <div class="row" style="gap:6px">
                <form method="POST" action="{{ route('admin.settlements.update', ['settlement' => $settlement->id, 'action' => 'confirm']) }}">@csrf<button class="btn-g btn-sm">تأكيد</button></form>
                <form method="POST" action="{{ route('admin.settlements.update', ['settlement' => $settlement->id, 'action' => 'reject']) }}">@csrf<button class="btn-r btn-sm">رفض</button></form>
              </div>
            @else
              <span class="sm mut">—</span>
            @endif
          </td>
        </tr>
      @empty
        <tr><td colspan="9" class="empty">مفيش تحويلات</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

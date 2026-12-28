@extends('layouts.admin')
@section('title', 'الإعدادات')

@section('content')
<h1>الإعدادات</h1>

<form method="POST" action="{{ route('admin.settings.update') }}">
  @csrf
  <div class="grid g2">
    <div class="card">
      <h3>الأسعار</h3>
      <div class="field"><label>فتحة العداد (ج.م)</label><input name="base_fare" inputmode="decimal" value="{{ $settings['base_fare'] }}"></div>
      <div class="field"><label>سعر الكيلو (ج.م)</label><input name="per_km" inputmode="decimal" value="{{ $settings['per_km'] }}"></div>
      <div class="field"><label>سعر الدقيقة (ج.م)</label><input name="per_min" inputmode="decimal" value="{{ $settings['per_min'] }}"></div>
      <div class="field"><label>أقل أجرة (ج.م)</label><input name="min_fare" inputmode="decimal" value="{{ $settings['min_fare'] }}"></div>
      <div class="field"><label>رسوم الحجز على العميل (ج.م)</label><input name="booking_fee" inputmode="decimal" value="{{ $settings['booking_fee'] }}"></div>
      <div class="field"><label>متوسط السرعة (كم/ساعة) — بتأثر على حساب الوقت</label><input name="avg_speed_kmh" inputmode="decimal" value="{{ $settings['avg_speed_kmh'] }}"></div>
    </div>

    <div class="card">
      <h3>العمولة والمكافأة</h3>
      <div class="field"><label>نسبة العمولة على السواق (%)</label><input name="commission_pct" inputmode="decimal" value="{{ $settings['commission_pct'] }}"></div>
      <div class="field"><label>مكافأة: كل كام مشوار مكتمل يبقى اللي بعده ببلاش</label><input name="free_ride_every" inputmode="numeric" value="{{ $settings['free_ride_every'] }}"></div>
      <div class="field">
        <label>المكافأة شغالة؟</label>
        <select name="free_ride_enabled">
          <option value="1" @selected($settings['free_ride_enabled'])>أيوه</option>
          <option value="0" @selected(! $settings['free_ride_enabled'])>لأ</option>
        </select>
      </div>

      <div class="divider"></div>

      <h3>التحصيل والدعم</h3>
      <div class="field"><label>رقم إنستاباي</label><input name="instapay" value="{{ $settings['instapay'] }}"></div>
      <div class="field"><label>رقم فودافون كاش</label><input name="vodafone_cash" value="{{ $settings['vodafone_cash'] }}"></div>
      <div class="field"><label>الاسم المسجل عليه التحويل</label><input name="payee_name" value="{{ $settings['payee_name'] }}"></div>
      <div class="field"><label>رقم الدعم</label><input name="support_phone" value="{{ $settings['support_phone'] }}"></div>
      <div class="field"><label>المدينة</label><input name="city" value="{{ $settings['city'] }}"></div>
      <div class="field"><label>العملة</label><input name="currency" value="{{ $settings['currency'] }}"></div>
    </div>
  </div>
  <button class="btn btn-p" type="submit">حفظ الإعدادات</button>
</form>
@endsection

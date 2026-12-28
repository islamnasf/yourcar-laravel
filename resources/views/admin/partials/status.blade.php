@php
  $map = [
    'requested' => ['جاري البحث', 'b-new'],
    'accepted' => 'في الطريق',
    'arrived' => 'وصل',
    'started' => 'بدأت',
    'completed' => 'مكتملة',
    'cancelled' => 'ملغية',
    'pending' => 'مستني موافقة',
    'active' => 'نشط',
    'suspended' => 'موقوف',
    'confirmed' => 'مؤكد',
    'rejected' => 'مرفوض',
  ];
  $entry = $map[$status] ?? [$status, 'b-mut'];
  $label = is_array($entry) ? $entry[0] : $entry;
  $class = match ($status) {
      'completed', 'active', 'confirmed' => 'b-ok',
      'cancelled', 'suspended', 'rejected' => 'b-bad',
      'accepted', 'arrived', 'started' => 'b-info',
      'requested', 'pending' => 'b-new',
      default => 'b-mut',
  };
@endphp
<span class="badge {{ $class }}">{{ $label }}</span>

@extends('layouts.app')
@section('title', 'cafe.exe · Pembayaran')

@section('content')
@php
  $pyLabels = ['Belum dibayar', 'Menunggu verifikasi', 'Lunas'];
  $mbLabels = ['tunai' => 'Tunai', 'qris' => 'QRIS', 'transfer' => 'Transfer'];
@endphp
<div style="max-width:480px">
  <div class="win">
    <div class="tt"><span>pembayaran.exe</span><span>_ □ x</span></div>
    <div class="in">
      <div class="row">
        <b>{{ $order->order_code }} · Meja {{ $order->table_number }}</b>
        <span class="tag s{{ $order->payment_status }}">{{ $pyLabels[$order->payment_status] ?? '-' }}, {{ $mbLabels[$order->payment_method] ?? '-' }}</span>
      </div>
      <p class="mut">
        @foreach($order->items as $it)
          {{ $it->qty }}× {{ $it->menu_name }}{{ !$loop->last ? ', ' : '' }}
        @endforeach
      </p>
      <div class="row" style="margin:12px 0">
        <b>Total bayar</b>
        <span class="big2">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
      </div>

      @if($order->payment_status === 2)
        <p><b>Pembayaran lunas.</b> Terima kasih, pesananmu sedang disiapkan.</p>
        <a href="{{ route('receipt', $order) }}" class="btn go">Lihat struk</a>
      @elseif($order->payment_status === 1)
        <p><b>Menunggu verifikasi kasir.</b> Status berubah menjadi lunas setelah kasir memeriksa pembayaranmu.</p>
      @elseif($order->payment_method === 'tunai')
        <p>Bayar tunai di kasir. Sebutkan kode <b>{{ $order->order_code }}</b> dan nomor meja {{ $order->table_number }}, lalu kasir akan mengonfirmasi pembayaranmu.</p>
      @elseif($order->payment_method === 'qris')
        <p>Scan kode QRIS ini lewat e-wallet atau mobile banking.</p>
        <div style="display:flex;justify-content:center;margin:12px 0">
          <div class="qr" role="img" aria-label="Kode QRIS contoh">
            @php $seed = $order->id * 7919 + 13; @endphp
            @for($r = 0; $r < 21; $r++)
              @for($c = 0; $c < 21; $c++)
                @php
                  $isFinder = ($r < 7 && $c < 7) || ($r < 7 && $c >= 14) || ($r >= 14 && $c < 7);
                  if ($isFinder) {
                    $ir = $r >= 14 ? $r - 14 : $r;
                    $ic = $c >= 14 ? $c - 14 : $c;
                    $on = ($ir === 0 || $ir === 6 || $ic === 0 || $ic === 6 || ($ir >= 2 && $ir <= 4 && $ic >= 2 && $ic <= 4));
                  } else {
                    $seed = ($seed * 1103515245 + 12345) & 2147483647;
                    $on = (($seed >> 16) & 1) === 1;
                  }
                @endphp
                <i class="{{ $on ? 'k' : '' }}"></i>
              @endfor
            @endfor
          </div>
        </div>
        <form method="POST" action="{{ route('payment.paid', $order) }}">@csrf<button type="submit" class="go" style="width:100%">Saya sudah bayar</button></form>
      @else
        <p>Transfer sesuai total ke rekening berikut.</p>
        <div class="card" style="margin:12px 0">
          <div class="mut">Bank BCA</div>
          <div class="big2">123 456 7890</div>
          <div>a.n. cafe.exe, berita: {{ $order->order_code }}</div>
        </div>
        <form method="POST" action="{{ route('payment.paid', $order) }}">@csrf<button type="submit" class="go" style="width:100%">Saya sudah bayar</button></form>
      @endif

      <p class="mut" style="margin-bottom:0">Ini simulasi, tidak ada uang yang diproses.</p>
    </div>
  </div>
  <a href="{{ route('history') }}" class="btn">Lihat riwayat pesanan</a>
</div>
@endsection
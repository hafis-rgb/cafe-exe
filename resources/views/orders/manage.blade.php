@extends('layouts.app')
@section('title', 'cafe.exe · Pesanan')

@section('content')
@php
  $u = auth()->user();
  $can = $u->role !== 'manajer';
  $adm = $u->role === 'admin';
  $stLabels = ['Baru', 'Diproses', 'Selesai'];
  $pyLabels = ['Belum dibayar', 'Menunggu verifikasi', 'Lunas'];
  $mbLabels = ['tunai' => 'Tunai', 'qris' => 'QRIS', 'transfer' => 'Transfer'];
@endphp
<div class="win">
  <div class="tt"><span>{{ $ar ? 'arsip_pesanan.exe' : 'pesanan_masuk.exe' }}</span><span>_ □ x</span></div>
  <div class="in">
    @if($stf)
      <div class="chips">
        <a href="{{ route('orders.manage', ['tab' => 0, 'status' => $pf]) }}" class="btn {{ !$ar ? 'on' : '' }}">Aktif</a>
        <a href="{{ route('orders.manage', ['tab' => 1]) }}" class="btn {{ $ar ? 'on' : '' }}">Arsip ({{ $archivedCount }})</a>
      </div>
    @endif

    @if(!$ar)
      <div class="chips">
        @foreach([-1 => 'Semua', 0 => 'Baru', 1 => 'Diproses', 2 => 'Selesai'] as $val => $lbl)
          <a href="{{ route('orders.manage', ['tab' => 0, 'status' => $val]) }}" class="btn {{ $pf === $val ? 'on' : '' }}">{{ $lbl }}</a>
        @endforeach
      </div>
    @endif

    @if($adm && !$ar)
      <form method="POST" action="{{ route('orders.bulkArchive') }}" class="row noprint" style="justify-content:flex-start;margin-bottom:12px" onsubmit="return confirm('Arsipkan pesanan selesai dan lunas sesuai pilihan?')">
        @csrf
        <select name="days" style="width:auto">
          <option value="0">Semua yang selesai dan lunas</option>
          <option value="3">Lebih dari 3 hari</option>
          <option value="7" selected>Lebih dari 7 hari</option>
          <option value="30">Lebih dari 30 hari</option>
        </select>
        <button type="submit">Arsipkan pesanan lama</button>
      </form>
    @endif

    @if($ar)
      <p class="mut" style="margin-top:0">Arsip berisi pesanan yang sudah selesai dan lunas. Pesanan tetap dihitung di laporan penjualan.{{ $adm ? '' : ' Anda hanya dapat melihat arsip.' }}</p>
    @elseif(!$can)
      <p class="mut">Manajer hanya dapat melihat pesanan.</p>
    @endif

    <div class="g g2">
      @forelse($orders as $o)
        <div class="card">
          <div class="row">
            <b>{{ $o->order_code }} · Meja {{ $o->table_number }}</b>
            <span>
              <span class="tag s{{ $o->status }}">{{ $stLabels[$o->status] ?? '-' }}</span>
              <span class="tag s{{ $o->payment_status }}">{{ $pyLabels[$o->payment_status] ?? '-' }}, {{ $mbLabels[$o->payment_method] ?? '-' }}</span>
            </span>
          </div>
          <p class="mut" style="margin:6px 0">{{ $o->user->name ?? '-' }}, {{ $o->created_at->locale('id')->translatedFormat('j M Y, H:i') }}</p>
          <p>@foreach($o->items as $it){{ $it->qty }}× {{ $it->menu_name }}{{ !$loop->last ? ', ' : '' }}@endforeach</p>
          @if($o->note)<p class="mut">Catatan: {{ $o->note }}</p>@endif
          @if($ar && $o->archived_at)<p class="mut">Diarsipkan: {{ $o->archived_at->locale('id')->translatedFormat('j M Y, H:i') }}</p>@endif

          <div class="row">
            <b>Rp {{ number_format($o->total_amount, 0, ',', '.') }}</b>
            <div class="row" style="gap:6px">
              @if($o->payment_status === 2)
                <a href="{{ route('receipt', $o) }}" class="btn">Struk</a>
              @endif
              @if($can)
                @if($o->payment_status < 2)
                  <form method="POST" action="{{ route('orders.confirmPay', $o) }}" style="margin:0">@csrf<button type="submit">Konfirmasi pembayaran</button></form>
                @endif
                @if($o->status < 2)
                  @if($o->status === 1 && $o->payment_status < 2)
                    <span class="mut">Konfirmasi bayar dulu</span>
                  @else
                    <form method="POST" action="{{ route('orders.advance', $o) }}" style="margin:0">@csrf<button type="submit" class="go">Jadikan {{ strtolower($stLabels[$o->status + 1]) }}</button></form>
                  @endif
                @endif
              @endif
              @if($adm && !$ar && $o->status === 2 && $o->payment_status === 2)
                <form method="POST" action="{{ route('orders.archive', $o) }}" style="margin:0">@csrf<input type="hidden" name="archive" value="1"><button type="submit">Arsipkan</button></form>
              @elseif($adm && $ar)
                <form method="POST" action="{{ route('orders.archive', $o) }}" style="margin:0">@csrf<input type="hidden" name="archive" value="0"><button type="submit" class="go">Kembalikan</button></form>
              @endif
            </div>
          </div>
        </div>
      @empty
        <p class="mut">{{ $ar ? 'Belum ada pesanan yang diarsipkan.' : 'Tidak ada pesanan pada status ini.' }}</p>
      @endforelse
    </div>
  </div>
</div>
@endsection
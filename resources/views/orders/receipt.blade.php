@extends('layouts.app')
@section('title', 'cafe.exe · Struk ' . $order->order_code)

@section('content')
@php
  $mbLabels = ['tunai' => 'Tunai', 'qris' => 'QRIS', 'transfer' => 'Transfer'];
  $strukNo = str_replace('PSN-', 'STR-', $order->order_code);
@endphp
<div class="win">
  <div class="tt"><span>struk.exe</span><span class="noprint">_ □ x</span></div>
  <div class="in">
    <div class="rc">
      <div class="rt">
        <b>cafe.exe</b><br>
        Jl. Halimun No. 12, Jakarta Selatan<br>
        WA 0812-5432-9876
      </div>
      <hr>
      <div class="rr"><span>No. struk</span><span>{{ $strukNo }}</span></div>
      <div class="rr"><span>Kode pesanan</span><span>{{ $order->order_code }}</span></div>
      <div class="rr"><span>Tanggal</span><span>{{ $order->created_at->locale('id')->translatedFormat('j M Y, H:i') }}</span></div>
      <div class="rr"><span>Meja</span><span>{{ $order->table_number }}</span></div>
      <div class="rr"><span>Pelanggan</span><span>{{ $order->user->name ?? '-' }}</span></div>
      <hr>
      @foreach($order->items as $it)
        <div>{{ $it->menu_name }}</div>
        <div class="rr"><span>{{ $it->qty }} x Rp {{ number_format($it->price, 0, ',', '.') }}</span><span>Rp {{ number_format($it->subtotal, 0, ',', '.') }}</span></div>
      @endforeach
      @if($order->note)
        <div class="mut">Catatan: {{ $order->note }}</div>
      @endif
      <hr>
      <div class="rr big"><span><b>TOTAL</b></span><span><b>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</b></span></div>
      <div class="rr"><span>Pembayaran</span><span>{{ $mbLabels[$order->payment_method] ?? '-' }}</span></div>
      <div class="rr"><span>Status</span><span>LUNAS</span></div>
      <hr>
      <div class="rt">
        Terima kasih sudah memesan!<br>
        Simpan struk ini sebagai bukti bayar.<br>
        <span class="mut">Struk prototipe, bukan bukti pajak resmi.</span>
      </div>
    </div>

    <div class="row noprint" style="margin-top:16px;justify-content:center">
      <a href="javascript:history.back()" class="btn">Kembali</a>
      <button type="button" class="go" onclick="window.print()">Cetak struk</button>
    </div>
  </div>
</div>
@endsection
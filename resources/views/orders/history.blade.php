@extends('layouts.app')
@section('title', 'cafe.exe · Riwayat Pesanan')

@section('content')
@php
  $stLabels = ['Baru', 'Diproses', 'Selesai'];
  $pyLabels = ['Belum dibayar', 'Menunggu verifikasi', 'Lunas'];
  $mbLabels = ['tunai' => 'Tunai', 'qris' => 'QRIS', 'transfer' => 'Transfer'];
@endphp
<div class="win">
  <div class="tt"><span>riwayat_pesanan.log</span><span>_ □ x</span></div>
  <div class="in">
    @if($orders->isEmpty())
      <p>Belum ada pesanan. <a href="{{ route('menu') }}">Mulai pesan</a>.</p>
    @else
      <div class="tw">
        <table>
          <thead>
            <tr><th>Kode</th><th>Waktu</th><th>Meja</th><th>Pesanan</th><th>Total</th><th>Status</th><th>Pembayaran</th></tr>
          </thead>
          <tbody>
            @foreach($orders as $o)
              <tr>
                <td>{{ $o->order_code }}</td>
                <td>{{ $o->created_at->locale('id')->translatedFormat('j M Y, H:i') }}</td>
                <td>{{ $o->table_number }}</td>
                <td>
                  @foreach($o->items as $it){{ $it->qty }}× {{ $it->menu_name }}{{ !$loop->last ? ', ' : '' }}@endforeach
                  @if($o->note)<br><span class="mut">Catatan: {{ $o->note }}</span>@endif
                </td>
                <td>Rp {{ number_format($o->total_amount, 0, ',', '.') }}</td>
                <td><span class="tag s{{ $o->status }}">{{ $stLabels[$o->status] ?? '-' }}</span></td>
                <td>
                  <span class="tag s{{ $o->payment_status }}">{{ $pyLabels[$o->payment_status] ?? '-' }}, {{ $mbLabels[$o->payment_method] ?? '-' }}</span><br>
                  @if($o->payment_status < 2)
                    <a href="{{ route('payment', $o) }}" class="btn" style="margin-top:4px">{{ $o->payment_status ? 'Lihat' : 'Bayar' }}</a>
                  @else
                    <a href="{{ route('receipt', $o) }}" class="btn" style="margin-top:4px">Struk</a>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
</div>
@endsection
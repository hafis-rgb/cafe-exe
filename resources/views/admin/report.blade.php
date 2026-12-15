@extends('layouts.app')
@section('title', 'cafe.exe · Laporan Penjualan')

@section('content')
@php $mbLabels = ['tunai' => 'Tunai', 'qris' => 'QRIS', 'transfer' => 'Transfer']; @endphp
<div class="win">
  <div class="tt"><span>laporan_penjualan.exe</span><span class="noprint">_ □ x</span></div>
  <div class="in">
    <div class="chips noprint">
      <a href="{{ route('report', ['from' => now()->toDateString(), 'to' => now()->toDateString()]) }}" class="btn">Hari ini</a>
      <a href="{{ route('report', ['from' => now()->subDays(6)->toDateString(), 'to' => now()->toDateString()]) }}" class="btn">7 hari</a>
      <a href="{{ route('report', ['from' => now()->subDays(29)->toDateString(), 'to' => now()->toDateString()]) }}" class="btn">30 hari</a>
    </div>

    <form method="GET" action="{{ route('report') }}" class="row noprint" style="align-items:flex-end;justify-content:flex-start">
      <div><label>Dari</label><input type="date" name="from" value="{{ $from }}"></div>
      <div><label>Sampai</label><input type="date" name="to" value="{{ $to }}"></div>
      <input type="hidden" name="day" value="{{ $selectedDay }}">
      <input type="hidden" name="sort" value="{{ $sortDir }}">
      <button type="submit" class="go">Terapkan</button>
      <button type="button" onclick="window.print()">Cetak laporan</button>
    </form>

    <div class="g g3" style="margin:16px 0">
      <div class="card"><div class="mut">total_pendapatan</div><div class="big2" style="font-size:18px">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div></div>
      <div class="card"><div class="mut">pesanan_selesai</div><div class="big2" style="font-size:18px">{{ $completedCount }}</div></div>
      <div class="card"><div class="mut">rata_rata_per_hari</div><div class="big2" style="font-size:18px">Rp {{ number_format($avgPerDay, 0, ',', '.') }}</div></div>
      <div class="card"><div class="mut">menu_terlaris</div><div class="big2" style="font-size:18px">{{ $topMenu }}</div></div>
    </div>

    <h3 style="margin:8px 0 4px">Pendapatan per hari</h3>
    <p class="mut noprint" style="margin:0 0 4px">Klik batang untuk menyaring tabel transaksi pada tanggal tersebut.</p>
    <div class="bars" style="gap:{{ count($dailyChart) > 20 ? '3px' : '10px' }}">
      @foreach($dailyChart as $dc)
        @php
          $h = max(3, (int) round(($dc['value'] / $maxChart) * 100));
          $nextDay = $selectedDay === $dc['date'] ? '' : $dc['date'];
        @endphp
        <a href="{{ route('report', ['from' => $from, 'to' => $to, 'day' => $nextDay, 'sort' => $sortDir]) }}"
           class="{{ $selectedDay === $dc['date'] ? 'sel' : '' }}"
           style="height:{{ $h }}%"
           title="{{ $dc['full_label'] }}: Rp {{ number_format($dc['value'], 0, ',', '.') }}, {{ $dc['count'] }} pesanan">
          @if(count($dailyChart) <= 10 && $dc['value'] > 0)<b>{{ round($dc['value'] / 1000) }}k</b>@endif
          <span>{{ count($dailyChart) <= 10 || $loop->index % max(1, (int) ceil(count($dailyChart)/6)) === 0 ? $dc['label'] : '' }}</span>
        </a>
      @endforeach
    </div>

    <div class="row" style="margin:6px 0 10px">
      <h3>Daftar transaksi{{ $selectedDay ? ' · ' . $selectedDay : '' }}</h3>
      <span class="noprint">
        @if($selectedDay)
          <a href="{{ route('report', ['from' => $from, 'to' => $to, 'sort' => $sortDir]) }}" class="btn">Tampilkan semua</a>
        @endif
        <a href="{{ route('report', ['from' => $from, 'to' => $to, 'day' => $selectedDay, 'sort' => $sortDir === 'asc' ? 'desc' : 'asc']) }}" class="btn">
          Urutan: {{ $sortDir === 'asc' ? 'terlama dulu' : 'terbaru dulu' }}
        </a>
      </span>
    </div>

    @if($tableOrders->isEmpty())
      <p class="mut">Tidak ada transaksi selesai pada rentang tanggal ini.</p>
    @else
      <div class="tw">
        <table>
          <thead>
            <tr><th>Kode</th><th>Tanggal</th><th>Pelanggan</th><th>Pesanan</th><th>Kasir</th><th>Metode</th><th>Total</th></tr>
          </thead>
          <tbody>
            @foreach($tableOrders as $o)
              <tr>
                <td>{{ $o->order_code }}</td>
                <td>{{ $o->created_at->locale('id')->translatedFormat('j M Y, H:i') }}</td>
                <td>{{ $o->user->name ?? '-' }}</td>
                <td>@foreach($o->items as $it){{ $it->qty }}× {{ $it->menu_name }}{{ !$loop->last ? ', ' : '' }}@endforeach</td>
                <td>{{ $o->cashier->name ?? '-' }}</td>
                <td>{{ $mbLabels[$o->payment_method] ?? '-' }}</td>
                <td>Rp {{ number_format($o->total_amount, 0, ',', '.') }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <p class="row"><span>{{ $tableOrders->count() }} pesanan selesai</span><b class="big2">Rp {{ number_format($tableOrders->sum('total_amount'), 0, ',', '.') }}</b></p>
    @endif
  </div>
</div>
@endsection
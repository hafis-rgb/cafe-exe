@extends('layouts.app')
@section('title', 'cafe.exe · Dashboard')

@section('content')
<div class="g g3" style="margin-bottom:24px">
  <div class="win" style="margin:0"><div class="tt"><span>pesanan_hari_ini</span></div><div class="in big2">{{ $todayOrders->count() }}</div></div>
  <div class="win" style="margin:0"><div class="tt"><span>pendapatan_hari_ini</span></div><div class="in big2">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div></div>
  <div class="win" style="margin:0"><div class="tt"><span>belum_selesai</span></div><div class="in big2">{{ $pendingCount }}</div></div>
  <div class="win" style="margin:0"><div class="tt"><span>menu_terlaris</span></div><div class="in"><b>{{ $topMenu }}</b></div></div>
</div>

<div class="win">
  <div class="tt"><span>pendapatan_7_hari.exe</span><span>_ □ x</span></div>
  <div class="in">
    <div class="bars">
      @foreach($days as $d)
        @php $h = max(3, (int) round(($d['value'] / $maxVal) * 100)); @endphp
        <div class="{{ $d['is_today'] ? 't' : '' }}" style="height:{{ $h }}%" title="{{ $d['label'] }}: Rp {{ number_format($d['value'], 0, ',', '.') }}">
          @if($d['value'] > 0)<b>{{ round($d['value'] / 1000) }}k</b>@endif
          <span>{{ $d['label'] }}</span>
        </div>
      @endforeach
    </div>
    <p class="mut" style="margin:0">Urut dari tanggal terlama ke terbaru, dihitung dari pesanan selesai dan lunas. <a href="{{ route('report') }}">Lihat laporan</a>.</p>
  </div>
</div>
@endsection
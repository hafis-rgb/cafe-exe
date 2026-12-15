@extends('layouts.app')
@section('title', 'cafe.exe · Beranda')

@section('content')
<div class="win">
  <div class="tt"><span>cafe.exe</span><span>_ □ x</span></div>
  <div class="in">
    <div class="big">cafe.exe</div>
    <h2 style="margin:10px 0 12px;font-size:20px">Pesan dari meja, tanpa antre.</h2>
    <p class="mut" style="margin:2px 0">&gt; menyalakan mesin espresso... selesai</p>
    <p class="mut" style="margin:2px 0">&gt; memuat menu hari ini... {{ $menuCount }} item</p>
    <p class="mut" style="margin:2px 0">&gt; siap menerima pesanan</p>
    <div style="margin-top:18px">
      @auth
        @php
          $homeRoute = match(auth()->user()->role) {
            'pengguna' => 'menu',
            'kasir' => 'orders.manage',
            default => 'dashboard',
          };
        @endphp
        <a href="{{ route($homeRoute) }}" class="btn go">Buka halaman saya</a>
      @else
        <a href="{{ route('menu') }}" class="btn go">Lihat menu</a>
        <a href="{{ route('register') }}" class="btn">Buat akun</a>
      @endauth
    </div>
  </div>
</div>

<div class="g g3">
  <div class="win" style="margin:0"><div class="tt"><span>jam_buka.txt</span></div><div class="in">Setiap hari<br><b>08.00 sampai 22.00</b></div></div>
  <div class="win" style="margin:0"><div class="tt"><span>lokasi.txt</span></div><div class="in">Jl. Halimun No. 12<br><b>Jakarta Selatan</b></div></div>
  <div class="win" style="margin:0"><div class="tt"><span>kontak.txt</span></div><div class="in">WhatsApp<br><b>0812-5432-9876</b></div></div>
</div>

<div style="height:24px"></div>

<div class="win">
  <div class="tt"><span>cara_pesan.txt</span></div>
  <div class="in">
    <div class="g g3">
      <div><h3>1. Pilih menu</h3><p class="mut">Cari dan tambahkan ke keranjang.</p></div>
      <div><h3>2. Isi nomor meja</h3><p class="mut">Tulis catatan jika perlu.</p></div>
      <div><h3>3. Pantau status</h3><p class="mut">Baru, diproses, lalu selesai.</p></div>
    </div>
  </div>
</div>
@endsection
@extends('layouts.app')
@section('title', 'cafe.exe · Menu')

@section('content')
<div class="win">
  <div class="tt"><span>menu.exe</span><span>_ □ x</span></div>
  <div class="in">
    <form method="GET" action="{{ route('menu') }}" class="row" style="align-items:stretch">
      <input type="text" name="q" value="{{ $q }}" placeholder="Cari menu, misalnya kopi" style="flex:1 1 200px">
      <input type="hidden" name="cat" value="{{ $cat }}">
      <select name="sort" style="width:auto;min-width:12em" onchange="this.form.submit()">
        <option value="d" {{ $sort === 'd' ? 'selected' : '' }}>Urutan awal</option>
        <option value="lo" {{ $sort === 'lo' ? 'selected' : '' }}>Termurah</option>
        <option value="hi" {{ $sort === 'hi' ? 'selected' : '' }}>Termahal</option>
        <option value="az" {{ $sort === 'az' ? 'selected' : '' }}>A sampai Z</option>
      </select>
      <button type="submit" class="go">Cari</button>
    </form>

    <div class="chips">
      <a href="{{ route('menu', ['q' => $q, 'sort' => $sort, 'cat' => 'Semua']) }}" class="btn {{ $cat === 'Semua' ? 'on' : '' }}">Semua</a>
      @foreach($categories as $c)
        <a href="{{ route('menu', ['q' => $q, 'sort' => $sort, 'cat' => $c->name]) }}" class="btn {{ $cat === $c->name ? 'on' : '' }}">{{ $c->name }}</a>
      @endforeach
    </div>

    <div class="g g3">
      @forelse($menus as $m)
        @php
          $u = auth()->user();
          $qtyInCart = ($u && $u->role === 'pengguna') ? ($cart[$m->id] ?? 0) : 0;
        @endphp
        <div class="card">
          <div class="em">
            @if($m->image_url)
              <img src="{{ $m->image_url }}" alt="{{ $m->name }}" loading="lazy">
            @else
              {{ $m->emoji }}
            @endif
          </div>
          <b>{{ $m->name }}</b>
          <p style="margin:6px 0"><span class="tag">{{ $m->category->name ?? '-' }}</span></p>
          <div class="row">
            <b>Rp {{ number_format($m->price, 0, ',', '.') }}</b>
            @if(!$m->is_available)
              <span class="mut">Habis</span>
            @elseif(!$u)
              <a href="{{ route('login') }}" class="btn go">Tambah</a>
            @elseif($u->role === 'pengguna')
              @if($qtyInCart > 0)
                <div class="row" style="gap:6px">
                  <form method="POST" action="{{ route('cart.update', $m) }}" style="margin:0">@csrf<input type="hidden" name="delta" value="-1"><button type="submit">−</button></form>
                  <b>{{ $qtyInCart }}</b>
                  <form method="POST" action="{{ route('cart.update', $m) }}" style="margin:0">@csrf<input type="hidden" name="delta" value="1"><button type="submit">+</button></form>
                </div>
              @else
                <form method="POST" action="{{ route('cart.add', $m) }}" style="margin:0">
                  @csrf
                  <button type="submit" class="go">Tambah</button>
                </form>
              @endif
            @endif
          </div>
        </div>
      @empty
        <p class="mut">Menu tidak ditemukan. Coba kata kunci lain.</p>
      @endforelse
    </div>
  </div>
</div>
@endsection
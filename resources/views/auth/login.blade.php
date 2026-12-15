@extends('layouts.app')
@section('title', 'cafe.exe · Login')

@section('content')
<div style="max-width:460px">
  <div class="win">
    <div class="tt"><span>login.exe</span><span>_ □ x</span></div>
    <div class="in">
      <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
        <label>Kata sandi</label>
        <input type="password" name="password" required autocomplete="current-password">
        <button type="submit" class="go" style="width:100%;margin-top:16px">Masuk</button>
      </form>
      <p class="mut">Belum punya akun? <a href="{{ route('register') }}">Daftar</a>.</p>
    </div>
  </div>
</div>
@endsection
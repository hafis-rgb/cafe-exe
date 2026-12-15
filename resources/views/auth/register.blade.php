@extends('layouts.app')
@section('title', 'cafe.exe · Daftar')

@section('content')
<div style="max-width:460px">
  <div class="win">
    <div class="tt"><span>daftar.exe</span><span>_ □ x</span></div>
    <div class="in">
      <form method="POST" action="{{ route('register.post') }}">
        @csrf
        <label>Nama lengkap</label>
        <input type="text" name="name" value="{{ old('name') }}" required maxlength="60">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        <label>Kata sandi (minimal 6 karakter)</label>
        <input type="password" name="password" required minlength="6">
        <label>Ulangi kata sandi</label>
        <input type="password" name="password_confirmation" required minlength="6">
        <button type="submit" class="go" style="width:100%;margin-top:16px">Buat akun</button>
      </form>
      <p class="mut">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>.</p>
    </div>
  </div>
</div>
@endsection
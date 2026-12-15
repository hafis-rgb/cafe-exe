@extends('layouts.app')
@section('title', 'cafe.exe · Akun Pengguna')

@section('content')
<div class="win">
  <div class="tt"><span>akun_pengguna.exe</span><span>_ □ x</span></div>
  <div class="in">
    <h3>Tambah akun baru</h3>
    <form method="POST" action="{{ route('admin.users.store') }}" class="g g3" style="margin-bottom:24px">
      @csrf
      <div><label>Nama</label><input type="text" name="name" required maxlength="60"></div>
      <div><label>Email</label><input type="email" name="email" required></div>
      <div><label>Kata sandi</label><input type="password" name="password" required minlength="6"></div>
      <div>
        <label>Level</label>
        <select name="role">
          <option value="kasir">kasir</option>
          <option value="manajer">manajer</option>
          <option value="admin">admin</option>
          <option value="pengguna">pengguna</option>
        </select>
      </div>
      <div style="display:flex;align-items:flex-end;gap:12px">
        <label style="margin:0 0 8px"><input type="checkbox" name="is_active" style="width:auto" checked> Aktif</label>
        <button type="submit" class="go">Tambah akun</button>
      </div>
    </form>

    <h3>Daftar akun</h3>
    <div class="tw">
      <table>
        <thead><tr><th>Nama</th><th>Email</th><th>Level</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
          @foreach($users as $u)
            <tr>
              <td>{{ $u->name }}</td>
              <td>{{ $u->email }}</td>
              <td>{{ $u->role }}</td>
              <td><span class="tag {{ $u->is_active ? 's2' : 's1' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
              <td>
                @if(auth()->id() !== $u->id)
                  <form method="POST" action="{{ route('admin.users.destroy', $u) }}" style="margin:0" onsubmit="return confirm('Hapus akun ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="del">Hapus</button>
                  </form>
                @else
                  <span class="mut">Akun aktif</span>
                @endif
              </td>
            </tr>
            <tr>
              <td colspan="5" style="background:rgba(0,0,0,.02)">
                <form method="POST" action="{{ route('admin.users.update', $u) }}" class="row" style="justify-content:flex-start">
                  @csrf @method('PUT')
                  <input type="text" name="name" value="{{ $u->name }}" style="width:auto" required>
                  <input type="email" name="email" value="{{ $u->email }}" style="width:auto" required>
                  <input type="password" name="password" placeholder="Sandi baru (opsional)" style="width:auto">
                  <select name="role" style="width:auto">
                    @foreach(['admin', 'manajer', 'kasir', 'pengguna'] as $r)
                      <option value="{{ $r }}" {{ $u->role === $r ? 'selected' : '' }}>{{ $r }}</option>
                    @endforeach
                  </select>
                  @if(auth()->id() !== $u->id)
                    <label style="margin:0"><input type="checkbox" name="is_active" style="width:auto" {{ $u->is_active ? 'checked' : '' }}> Aktif</label>
                  @endif
                  <button type="submit">Update</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
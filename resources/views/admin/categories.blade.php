@extends('layouts.app')
@section('title', 'cafe.exe · Kategori')

@section('content')
<div class="win">
  <div class="tt"><span>kategori.exe</span><span>_ □ x</span></div>
  <div class="in">
    <form method="POST" action="{{ route('admin.categories.store') }}" class="row" style="justify-content:flex-start;margin-bottom:18px">
      @csrf
      <input type="text" name="name" placeholder="Nama kategori baru" maxlength="30" style="width:auto;min-width:220px" required>
      <button type="submit" class="go">Tambah kategori</button>
    </form>

    <div class="tw">
      <table>
        <thead><tr><th>Nama</th><th>Jumlah menu</th><th>Aksi</th></tr></thead>
        <tbody>
          @foreach($categories as $c)
            <tr>
              <td>
                <form method="POST" action="{{ route('admin.categories.update', $c) }}" class="row" style="justify-content:flex-start;margin:0">
                  @csrf @method('PUT')
                  <input type="text" name="name" value="{{ $c->name }}" maxlength="30" style="width:auto" required>
                  <button type="submit">Simpan</button>
                </form>
              </td>
              <td>{{ $c->menus_count }}</td>
              <td>
                <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" style="margin:0" onsubmit="return confirm('Hapus kategori ini?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="del">Hapus</button>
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
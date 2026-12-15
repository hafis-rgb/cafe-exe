@extends('layouts.app')
@section('title', 'cafe.exe · Kelola Menu')

@section('content')
<div class="win">
  <div class="tt"><span>kelola_menu.exe</span><span>_ □ x</span></div>
  <div class="in">
    <h3>Tambah menu baru</h3>
    <form method="POST" action="{{ route('admin.menus.store') }}" enctype="multipart/form-data" class="g g2" style="margin-bottom:24px">
      @csrf
      <div>
        <label>Nama menu</label>
        <input type="text" name="name" required maxlength="60">
      </div>
      <div>
        <label>Kategori</label>
        <select name="category_id">
          @foreach($categories as $c)
            <option value="{{ $c->id }}">{{ $c->name }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label>Harga (Rp)</label>
        <input type="number" name="price" min="1" required>
      </div>
      <div>
        <label>Ikon cadangan (emoji)</label>
        <input type="text" name="emoji" value="☕" maxlength="10">
      </div>
      <div>
        <label>Upload foto dari perangkat (opsional)</label>
        <input type="file" name="image_file" accept="image/*">
      </div>
      <div>
        <label>Atau URL foto (opsional)</label>
        <input type="url" name="image_url" placeholder="https://...">
      </div>
      <div style="grid-column:1/-1">
        <label><input type="checkbox" name="is_available" style="width:auto" checked> Tersedia</label>
        <button type="submit" class="go" style="margin-top:10px">Simpan menu</button>
      </div>
    </form>

    <h3>Daftar menu</h3>
    <div class="tw">
      <table>
        <thead><tr><th></th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Tersedia</th><th>Aksi</th></tr></thead>
        <tbody>
          @foreach($menus as $m)
            <tr>
              <td><span class="th">@if($m->image_url)<img src="{{ $m->image_url }}" alt="{{ $m->name }}">@else{{ $m->emoji }}@endif</span></td>
              <td>{{ $m->name }}</td>
              <td>{{ $m->category->name ?? '-' }}</td>
              <td>Rp {{ number_format($m->price, 0, ',', '.') }}</td>
              <td><span class="tag {{ $m->is_available ? 's2' : 's1' }}">{{ $m->is_available ? 'Ya' : 'Tidak' }}</span></td>
              <td>
                <form method="POST" action="{{ route('admin.menus.destroy', $m) }}" style="margin:0;display:inline" onsubmit="return confirm('Hapus menu ini?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="del">Hapus</button>
                </form>
              </td>
            </tr>
            <tr>
              <td colspan="6" style="background:rgba(0,0,0,.02)">
                <form method="POST" action="{{ route('admin.menus.update', $m) }}" enctype="multipart/form-data" class="row" style="justify-content:flex-start">
                  @csrf @method('PUT')
                  <input type="text" name="name" value="{{ $m->name }}" style="width:auto;min-width:150px" required>
                  <select name="category_id" style="width:auto">
                    @foreach($categories as $c)
                      <option value="{{ $c->id }}" {{ $m->category_id === $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                  </select>
                  <input type="number" name="price" value="{{ $m->price }}" style="width:120px" min="1" required>
                  <input type="text" name="emoji" value="{{ $m->emoji }}" style="width:65px">
                  <input type="file" name="image_file" accept="image/*" style="width:auto">
                  <label style="margin:0"><input type="checkbox" name="is_available" style="width:auto" {{ $m->is_available ? 'checked' : '' }}> Tersedia</label>
                  @if($m->image_path)
                    <label style="margin:0"><input type="checkbox" name="remove_image" style="width:auto"> Hapus foto</label>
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
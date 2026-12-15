@extends('layouts.app')
@section('title', 'cafe.exe · Keranjang')

@section('content')
@if(empty($items))
  <div class="win">
    <div class="tt"><span>keranjang.exe</span><span>_ □ x</span></div>
    <div class="in"><p>Keranjang kosong. <a href="{{ route('menu') }}">Pilih menu dulu</a>.</p></div>
  </div>
@else
  <div class="g g2" style="grid-template-columns:repeat(auto-fit,minmax(300px,1fr))">
    <div class="win">
      <div class="tt"><span>keranjang.exe</span><span>_ □ x</span></div>
      <div class="in">
        <div class="tw">
          <table>
            <thead><tr><th>Menu</th><th>Jumlah</th><th>Subtotal</th></tr></thead>
            <tbody>
              @foreach($items as $row)
                @php $m = $row['menu']; @endphp
                <tr>
                  <td>
                    <span class="th">@if($m->image_url)<img src="{{ $m->image_url }}" alt="{{ $m->name }}">@else{{ $m->emoji }}@endif</span>
                    {{ $m->name }}<br><span class="mut">Rp {{ number_format($m->price, 0, ',', '.') }}</span>
                  </td>
                  <td>
                    <div class="row" style="gap:6px;justify-content:flex-start">
                      <form method="POST" action="{{ route('cart.update', $m) }}" style="margin:0">@csrf<input type="hidden" name="delta" value="-1"><button type="submit">−</button></form>
                      <b>{{ $row['qty'] }}</b>
                      <form method="POST" action="{{ route('cart.update', $m) }}" style="margin:0">@csrf<input type="hidden" name="delta" value="1"><button type="submit">+</button></form>
                    </div>
                  </td>
                  <td>Rp {{ number_format($row['subtotal'], 0, ',', '.') }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="win">
      <div class="tt"><span>checkout.exe</span><span>_ □ x</span></div>
      <div class="in">
        <form method="POST" action="{{ route('checkout') }}">
          @csrf
          <label>Nomor meja</label>
          <input type="number" name="table_number" value="{{ old('table_number') }}" min="1" max="99" required>
          <label>Catatan (opsional)</label>
          <input type="text" name="note" value="{{ old('note') }}" maxlength="120">
          <label>Metode pembayaran</label>
          <select name="payment_method">
            <option value="tunai">Tunai di kasir</option>
            <option value="qris">QRIS</option>
            <option value="transfer">Transfer bank</option>
          </select>
          <div class="row" style="margin:16px 0">
            <b>Total</b>
            <span class="big2">Rp {{ number_format($total, 0, ',', '.') }}</span>
          </div>
          <button type="submit" class="go" style="width:100%">Kirim pesanan</button>
        </form>
      </div>
    </div>
  </div>
@endif
@endsection
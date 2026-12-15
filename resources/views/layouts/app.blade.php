<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>@yield('title', 'cafe.exe')</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Silkscreen:wght@400;700&family=Space+Mono:wght@400;700&display=swap">
<style>
:root{--bg:#8fc7b8;--panel:#fbf5e6;--ink:#2b1d16;--mut:#6b5646;--tb:#3b2316;--tbi:#fbf5e6;--acc:#7aa84a;--hi:#e6c79c;--pop:#e4577a;--dot:rgba(43,29,22,.16)}
@media(prefers-color-scheme:dark){:root{--bg:#17352f;--panel:#2b211a;--ink:#f3e9d8;--mut:#b7a38e;--tb:#e6c79c;--tbi:#2b211a;--acc:#8fbf5c;--hi:#5a4330;--pop:#f06a8c;--dot:rgba(243,233,216,.1)}}
*{box-sizing:border-box}
body{margin:0;color:var(--ink);background:var(--bg) radial-gradient(var(--dot) 1.5px,transparent 1.5px) 0 0/20px 20px;font:14px/1.55 'Space Mono',ui-monospace,Menlo,monospace}
h1,h2,h3,.px{font-family:'Silkscreen','Space Mono',monospace;font-weight:400;margin:0}
.bar{position:sticky;top:0;z-index:5;display:flex;gap:14px;align-items:center;padding:8px 14px;background:var(--panel);border-bottom:2px solid var(--ink);flex-wrap:wrap}
.logo{font:700 20px 'Silkscreen',monospace;white-space:nowrap;text-decoration:none;color:var(--ink)}
.logo i{display:inline-block;width:.55em;height:1em;margin-left:3px;background:var(--acc);vertical-align:-2px;animation:bl 1s steps(1) infinite}
@keyframes bl{50%{opacity:0}}
nav{display:flex;gap:6px;overflow-x:auto;padding:2px}
nav a{white-space:nowrap;padding:3px 10px;border:2px solid var(--ink);color:var(--ink);background:var(--panel);text-decoration:none;font-size:13px}
nav a.on{background:var(--ink);color:var(--panel)}
a:focus-visible,button:focus-visible,input:focus-visible,select:focus-visible{outline:3px solid var(--pop);outline-offset:2px}
main{max-width:1240px;margin:0 auto;padding:22px 14px 40px}
.win{background:var(--panel);border:2px solid var(--ink);box-shadow:5px 5px 0 var(--ink);margin-bottom:24px}
.tt{display:flex;justify-content:space-between;padding:4px 10px;background:var(--tb);color:var(--tbi);font:12px 'Silkscreen',monospace;border-bottom:2px solid var(--ink)}
.in{padding:16px}
.g{display:grid;gap:14px}.g2{grid-template-columns:repeat(auto-fit,minmax(250px,1fr))}.g3{grid-template-columns:repeat(auto-fit,minmax(190px,1fr))}
button,.btn{font:inherit;cursor:pointer;background:var(--hi);color:var(--ink);border:2px solid var(--ink);padding:5px 14px;box-shadow:3px 3px 0 var(--ink);text-decoration:none;display:inline-block}
button:active,.btn:active{transform:translate(2px,2px);box-shadow:1px 1px 0 var(--ink)}
.go{background:var(--acc);color:#1f160f;font-weight:700}.del{background:var(--pop);color:#fff}
input,select,textarea{font:inherit;width:100%;padding:7px 10px;border:2px solid var(--ink);background:var(--panel);color:var(--ink)}
label{display:block;font-size:12px;color:var(--mut);margin:10px 0 3px}
.card{border:2px solid var(--ink);padding:12px;background:var(--panel)}
.em{font-size:42px;text-align:center;height:150px;display:flex;align-items:center;justify-content:center;overflow:hidden;margin:-12px -12px 10px;border-bottom:2px solid var(--ink);background:var(--hi)}
.em img,.th img{width:100%;height:100%;object-fit:cover;display:block}
.th{display:inline-flex;align-items:center;justify-content:center;width:44px;height:44px;overflow:hidden;border:2px solid var(--ink);background:var(--hi);font-size:22px;vertical-align:middle;margin-right:6px}
.tag{display:inline-block;border:2px solid var(--ink);padding:0 8px;font-size:12px;background:var(--hi);color:#2b1d16}
.chips{display:flex;gap:8px;flex-wrap:wrap;margin:10px 0 16px}.chips .btn.on,.chips button.on{background:var(--ink);color:var(--panel)}
.s0{background:#e6c79c;color:#2b1d16}.s1{background:#f4a3b7;color:#2b1d16}.s2{background:#b5d98e;color:#2b1d16}
.tw{overflow-x:auto}table{width:100%;border-collapse:collapse}th,td{padding:8px;text-align:left;border-bottom:1px dashed var(--mut)}th{font:12px 'Silkscreen',monospace}
.big{font:700 clamp(40px,11vw,84px)/1 'Silkscreen',monospace;letter-spacing:-.02em}.big2{font:700 24px 'Silkscreen',monospace}
.row{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap}.mut{color:var(--mut)}
.bars{display:flex;justify-content:center;align-items:flex-end;gap:10px;height:160px;border-bottom:2px solid var(--ink);margin-bottom:26px;padding-top:22px}
.bars a,.bars div{flex:1;position:relative;background:var(--hi);border:2px solid var(--ink);border-bottom:0;text-decoration:none;color:var(--ink);max-width:140px}
.bars .t{background:var(--acc)}.bars .sel{outline:3px solid var(--pop);outline-offset:1px}
.bars span{position:absolute;bottom:-24px;left:50%;transform:translateX(-50%);text-align:center;white-space:nowrap;font-size:11px;color:var(--mut)}
.bars b{position:absolute;top:-18px;left:50%;transform:translateX(-50%);font-size:10px;font-weight:400;white-space:nowrap;color:var(--ink)}
.rc{font:12px/1.5 'Space Mono',ui-monospace,monospace;background:#fff;color:#000;padding:12px;border:1px dashed #777;max-width:320px;margin:0 auto}
.rc hr{border:0;border-top:1px dashed #000;margin:8px 0}.rt{text-align:center}.rr{display:flex;justify-content:space-between;gap:8px}.rc .mut{color:#444}.rc .big{font-size:14px}
.qr{display:grid;grid-template-columns:repeat(21,1fr);width:210px;height:210px;box-sizing:content-box;padding:10px;background:#fff;border:2px solid var(--ink)}.qr i{background:#fff}.qr i.k{background:#000}
.ft{text-align:center;color:var(--mut);padding:0 14px 28px;font-size:12px}
.alert{padding:10px 14px;border:2px solid var(--ink);margin-bottom:16px;background:var(--acc);color:#1f160f;font-weight:700}
.alert.err{background:var(--pop);color:#fff}
@media print{.bar,.noprint,.ft{display:none!important}.win{box-shadow:none}body{background:#fff;color:#000}}
</style>
</head>
<body>
<header class="bar">
  <a href="{{ route('beranda') }}" class="logo">cafe.exe<i></i></a>
  <nav>
    @php $u = auth()->user(); $cartCount = array_sum(session('cart', [])); @endphp
    @if(!$u)
      <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'on' : '' }}">Beranda</a>
      <a href="{{ route('menu') }}" class="{{ request()->routeIs('menu') ? 'on' : '' }}">Menu</a>
      <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'on' : '' }}">Login</a>
      <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'on' : '' }}">Daftar</a>
    @elseif($u->role === 'pengguna')
      <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'on' : '' }}">Beranda</a>
      <a href="{{ route('menu') }}" class="{{ request()->routeIs('menu') ? 'on' : '' }}">Menu</a>
      <a href="{{ route('cart') }}" class="{{ request()->routeIs('cart') ? 'on' : '' }}">Keranjang{{ $cartCount ? " ($cartCount)" : '' }}</a>
      <a href="{{ route('history') }}" class="{{ request()->routeIs('history') ? 'on' : '' }}">Riwayat</a>
    @elseif($u->role === 'kasir')
      <a href="{{ route('orders.manage') }}" class="{{ request()->routeIs('orders.manage') ? 'on' : '' }}">Pesanan</a>
    @elseif($u->role === 'manajer')
      <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'on' : '' }}">Dashboard</a>
      <a href="{{ route('report') }}" class="{{ request()->routeIs('report') ? 'on' : '' }}">Laporan</a>
      <a href="{{ route('orders.manage') }}" class="{{ request()->routeIs('orders.manage') ? 'on' : '' }}">Pesanan</a>
    @elseif($u->role === 'admin')
      <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'on' : '' }}">Dashboard</a>
      <a href="{{ route('orders.manage') }}" class="{{ request()->routeIs('orders.manage') ? 'on' : '' }}">Pesanan</a>
      <a href="{{ route('report') }}" class="{{ request()->routeIs('report') ? 'on' : '' }}">Laporan</a>
      <a href="{{ route('admin.menus') }}" class="{{ request()->routeIs('admin.menus') ? 'on' : '' }}">Kelola menu</a>
      <a href="{{ route('admin.categories') }}" class="{{ request()->routeIs('admin.categories') ? 'on' : '' }}">Kategori</a>
      <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'on' : '' }}">Akun</a>
    @endif
  </nav>
  @if($u)
    <div class="row" style="gap:8px;margin-left:auto">
      <span class="tag">{{ $u->name }} ({{ $u->role }})</span>
      <form method="POST" action="{{ route('logout') }}" style="margin:0">
        @csrf
        <button type="submit">Keluar</button>
      </form>
    </div>
  @endif
</header>

<main>
  @if(session('success')) <div class="alert">{{ session('success') }}</div> @endif
  @if(session('error')) <div class="alert err">{{ session('error') }}</div> @endif
  @if($errors->any()) <div class="alert err">{{ $errors->first() }}</div> @endif

  @yield('content')
</main>

<footer class="ft">cafe.exe · Sistem Pemesanan Kafe</footer>
</body>
</html>
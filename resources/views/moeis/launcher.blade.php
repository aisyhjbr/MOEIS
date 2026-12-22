<!doctype html>
<html lang="ms">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>MOEIS Fasa 1 | Aplikasi</title>
<link rel="stylesheet" href="{{ asset('moeis/app.css') }}">
</head>
<body class="launcher-mode">
<div id="launcher">
  <div class="launchhead">
    <a class="menu-launch" aria-label="Buka dashboard" href="{{ route('moeis.dashboard') }}">☰</a>
    <strong>Sistem Pengurusan Murid Generasi Baharu (MOEIS)</strong>
    <img src="{{ asset('moeis/illustration-1.webp') }}" alt="Kementerian Pendidikan Malaysia">
  </div>
  <nav class="launchbar">
    <a href="{{ route('moeis.index') }}">Laman Utama</a>
    <a href="{{ route('moeis.index') }}">Aplikasi</a>
    <a class="dashlink" href="{{ route('moeis.dashboard') }}">Papan Pemuka →</a>
  </nav>
  <div class="launchgrid">
    @foreach($modules as $key=>$mod)
      <a class="launchcard" href="{{ route('moeis.'.$key.'.index') }}">
        <img src="{{ asset('moeis/'.$mod['image']) }}" alt="">
        <span>{{ $mod['title'] }}</span>
      </a>
    @endforeach
  </div>
  <footer>MOEIS Fasa 1 · Prototaip Laravel MVC — Data demo dalam MySQL</footer>
</div>
</body>
</html>

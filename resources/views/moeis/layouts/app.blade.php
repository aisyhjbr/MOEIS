<!doctype html>
<html lang="ms">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $title }} | MOEIS</title>
<link rel="stylesheet" href="{{ asset('moeis/app.css') }}">
</head>
<body>
@include('moeis.partials.header')
<div class="shell">
    @include('moeis.partials.sidebar')
    <main id="main">
        @include('moeis.partials.banner')
        @if(session('success'))<div class="flash" role="status">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="flash error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @if($module) @include('moeis.partials.tabs') @endif
        @yield('content')
        <p class="note">MOEIS Fasa 1 · Prototaip local · Data dan integrasi simulasi</p>
    </main>
</div>
<script src="{{ asset('moeis/mvc.js') }}" defer></script>
</body>
</html>

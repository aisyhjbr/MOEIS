@extends('moeis.layouts.app')
@section('content')
@include('moeis.components.metrics')
<section class="panel"><h3>Pintasan Modul</h3><div class="quick">
@foreach($modules as $key=>$mod)<a href="{{ route('moeis.'.$key.'.index') }}"><b>{{ ['♟','▤','▣','⚙','⇄','?'][$loop->index] }}</b>{{ $mod['title'] }}</a>@endforeach
</div></section>
<section class="panel"><h3>Aliran pengurusan murid</h3><div class="flow"><span>Pengurusan Awam</span> → <span>Kemasukan</span> → <span>Profil Murid</span></div></section>
@include('moeis.components.logs')
@endsection

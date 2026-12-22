@extends('moeis.layouts.app')
@section('content')
    {{-- Dashboard profil-murid --}}
    @include('moeis.components.metrics')
    @include('moeis.components.shortcuts')
    @include('moeis.components.summary')
@endsection

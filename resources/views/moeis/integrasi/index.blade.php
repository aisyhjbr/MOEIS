@extends('moeis.layouts.app')
@section('content')
    {{-- Dashboard integrasi --}}
    @include('moeis.components.metrics')
    @include('moeis.components.shortcuts')
    @include('moeis.components.summary')
@endsection

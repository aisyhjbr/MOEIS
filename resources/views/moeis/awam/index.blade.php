@extends('moeis.layouts.app')
@section('content')
    {-- Dashboard awam --}
    @include('moeis.components.metrics')
    @include('moeis.components.shortcuts')
    @include('moeis.components.summary')
@endsection

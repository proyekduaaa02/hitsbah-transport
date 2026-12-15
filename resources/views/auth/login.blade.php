@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    @include('auth._slider-form', ['isRegister' => false])
@endsection

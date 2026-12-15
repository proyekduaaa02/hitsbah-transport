@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
    @include('auth._slider-form', ['isRegister' => true])
@endsection

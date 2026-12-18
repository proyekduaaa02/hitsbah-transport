@extends('layouts.app')

@section('title', 'Lupa Password')

@section('content')
    @include('auth._password-card', ['mode' => 'forgot'])
@endsection

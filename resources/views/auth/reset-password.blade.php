@extends('layouts.app')

@section('title', 'Atur Ulang Password')

@section('content')
    @include('auth._password-card', ['mode' => 'reset', 'token' => $token, 'email' => $email])
@endsection

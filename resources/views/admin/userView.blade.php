@extends('adminlte::page')

@section('title', 'Users')

@section('content_header')
<h1>User detail</h1>
@stop

@section('content')
@if(Session::has('message'))
<p class="alert {{ Session::get('alert-class', 'alert-info') }}">{{ Session::get('message') }}</p>
@endif

<div>
    <p><strong>First name:</strong> {{ $user->first_name }} </p>
    <p><strong>Last name:</strong> {{ $user->last_name }} </p>
    <p><strong>Email:</strong> {{ $user->email }} </p>
    <p><strong>Mobile:</strong> {{ $user->mobile }} </p>
    <p><strong>Date of birth:</strong> {{ \Carbon\Carbon::parse($user->birthdate)->format('Y-m-d') }} </p>
    <p><strong>NDIS number:</strong> {{ $user->ndis_number }} </p>
    <p><strong>Age:</strong> {{ $user->age }} </p>
    <p><strong>Is email verified:</strong> {{ $user->email_verified_at != null ? 'True' : 'False' }} </p>
    <p><strong>Is mobile verified:</strong> {{ $user->isVerifiyMobile == 1 ? 'True' : 'False' }} </p>
    <p><strong>Status:</strong> {{ $user->status != NULL ? $userStatus[$user->status] : "--" }} </p>
</div>

@stop

@section('css')
<link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
@stop
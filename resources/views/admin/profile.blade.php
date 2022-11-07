@extends('adminlte::page')

@section('title', 'Profile')

@section('content_header')
<h1>Profile</h1>
@stop

@section('content')
@if(Session::has('message'))
<p class="alert {{ Session::get('alert-class', 'alert-info') }}">{{ Session::get('message') }}</p>
@endif

<div>
    <p><strong>Name:</strong> {{ Auth::user()->first_name ." " . Auth::user()->last_name }} </p>
    <p><strong>Email:</strong> {{ Auth::user()->email }} </p>
    <a class="btn btn-primary" href="{{ route('admin.profileEdit') }}">Edit</a>
</div>
@stop

@section('css')
<link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
<script>
    console.log('Hi!');
</script>
@stop
@extends('adminlte::page')

@section('title', 'Profile')

@section('content_header')
<h1>Profile</h1>
@stop

@section('content')

<div>
    <p><strong>Name:</strong> {{ Auth::user()->first_name ." " . Auth::user()->last_name }} </p>
    <p><strong>Email:</strong> {{ Auth::user()->email }} </p>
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
@extends('adminlte::page')

@section('title', 'Profile')

@section('content_header')
<h1>Profile</h1>
@stop

@section('content')
<h3>{{ Auth::user()->first_name ." " . Auth::user()->last_name }}</h3>
<p class="title">{{ Auth::user()->email }}</p>
@stop

@section('css')
<link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
<script>
    console.log('Hi!');
</script>
@stop
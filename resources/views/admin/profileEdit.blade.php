@extends('adminlte::page')

@section('title', 'Profile')

@section('content_header')
<h1>Profile</h1>
@stop

@section('content')
@if(Session::has('message'))
<p class="alert {{ Session::get('alert-class', 'alert-info') }}">{{ Session::get('message') }}</p>
@endif

{!! Form::open(array('route' => ['admin.profileUpdate', Auth::user()->id],'method'=>'POST')) !!}
<div class="row">
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            {{ Form::label('First name') }}
            {!! Form::text('first_name', old('first_name') ? old('first_name') : Auth::user()->first_name, array('placeholder' => 'First name', 'class' => 'form-control')) !!}
        </div>
        @error('first_name')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            {{ Form::label('Last name') }}
            {!! Form::text('last_name', old('last_name') ? old('last_name') : Auth::user()->last_name, array('placeholder' => 'Last name', 'class' => 'form-control')) !!}
        </div>
        @error('last_name')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            {{ Form::label('Email') }}
            {!! Form::email('email', old('email') ? old('email') : Auth::user()->email, array('placeholder' => 'Email', 'class' => 'form-control')) !!}
        </div>
        @error('email')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-xs-12 col-sm-12 col-md-12 text-center">
        <button type="submit" class="btn btn-primary">Submit</button>
    </div>
</div>
{!! Form::close() !!}
@stop

@section('css')
<link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
<script>
    console.log('Hi!');
</script>
@stop
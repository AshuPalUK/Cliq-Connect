@extends('adminlte::page')

@section('title', 'Change password')

@section('content_header')
<h1>Change password</h1>
@stop

@section('content')
@if(Session::has('message'))
<p class="alert {{ Session::get('alert-class', 'alert-info') }}">{{ Session::get('message') }}</p>
@endif

{!! Form::open(array('route' => 'admin.changePasswordStore','method'=>'POST')) !!}
<div class="row">
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            {{ Form::label('Current Password') }}
            {!! Form::password('current_password', null, array('placeholder' => 'Current Password','class' => 'form-control')) !!}
        </div>
        @error('current_password')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            {{ Form::label('New Password') }}
            {!! Form::password('new_password', null, array('placeholder' => 'New Password','class' => 'form-control')) !!}
        </div>
        @error('new_password')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            {{ Form::label('Confirm Password') }}
            {!! Form::password('confirm_password', null, array('placeholder' => 'Confirm Password','class' => 'form-control')) !!}
        </div>
        @error('confirm_password')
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
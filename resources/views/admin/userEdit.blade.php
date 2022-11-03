@extends('adminlte::page')

@section('title', 'Users')

@section('content_header')
<h1>User edit</h1>
@stop

@section('content')
@if(Session::has('message'))
<p class="alert {{ Session::get('alert-class', 'alert-info') }}">{{ Session::get('message') }}</p>
@endif

{!! Form::open(array('route' => ['admin.users.update', $user->id],'method'=>'PATCH')) !!}
<div class="row">
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            {{ Form::label('First name') }}
            {!! Form::text('first_name', old('first_name') ? old('first_name') : $user->first_name, array('placeholder' => 'First name', 'class' => 'form-control')) !!}
        </div>
        @error('first_name')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            {{ Form::label('Last name') }}
            {!! Form::text('last_name', old('last_name') ? old('last_name') : $user->last_name, array('placeholder' => 'Last name', 'class' => 'form-control')) !!}
        </div>
        @error('last_name')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            {{ Form::label('Email') }}
            {!! Form::email('email', old('email') ? old('email') : $user->email, array('placeholder' => 'Email', 'class' => 'form-control')) !!}
        </div>
        @error('email')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            {{ Form::label('Mobile') }}
            {!! Form::text('mobile', old('mobile') ? old('mobile') : $user->mobile, array('placeholder' => 'Mobile', 'class' => 'form-control')) !!}
        </div>
        @error('mobile')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            {{ Form::label('Date of birth') }}
            {!! Form::text('birthdate', date('Y-m-d', strtotime(old('birthdate') ? old('birthdate') : $user->birthdate)), array('placeholder' => 'Date of birth', 'class' => 'form-control')) !!}
        </div>
        @error('birthdate')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            {{ Form::label('NDIS number') }}
            {!! Form::text('ndis_number', old('ndis_number') ? old('ndis_number') : $user->ndis_number, array('placeholder' => 'NDIS number', 'class' => 'form-control')) !!}
        </div>
        @error('ndis_number')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            {{ Form::label('Status') }}
            {{ Form::select('status', $statusList, $user->status, array('class'=>'form-control', 'placeholder'=>'Please select ...')) }}
        </div>
        @error('email_verified_at')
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
@stop
@extends('adminlte::page')

@section('title', 'Users')

@section('content_header')
@stop

@section('content')
@if(Session::has('message'))
<p class="alert {{ Session::get('alert-class', 'alert-info') }}">{{ Session::get('message') }}</p>
@endif

<div class="row">
    <div class="col-xs-12 col-sm-12 col-md-12">

        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">User edit</h3>
            </div>

            {!! Form::open(array('route' => ['admin.users.update', $user->id],'method'=>'PATCH')) !!}
            <div class="card-body row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="first_name">{{ Form::label('First name') }}</label>
                        {!! Form::text('first_name', old('first_name') ? old('first_name') : $user->first_name, array('placeholder' => 'First name', 'class' => 'form-control')) !!}

                        @error('first_name')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="last_name">{{ Form::label('Last name') }}</label>
                        {!! Form::text('last_name', old('last_name') ? old('last_name') : $user->last_name, array('placeholder' => 'Last name', 'class' => 'form-control')) !!}

                        @error('last_name')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">{{ Form::label('Email') }}</label>
                        {!! Form::email('email', old('email') ? old('email') : $user->email, array('placeholder' => 'Email', 'class' => 'form-control')) !!}

                        @error('email')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="mobile">{{ Form::label('Mobile') }}</label>
                        {!! Form::text('mobile', old('mobile') ? old('mobile') : $user->mobile, array('placeholder' => 'Mobile', 'class' => 'form-control')) !!}
                        @error('mobile')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="birthdate">{{ Form::label('Date of birth') }}</label>
                        {!! Form::text('birthdate', date('Y-m-d', strtotime(old('birthdate') ? old('birthdate') : $user->birthdate)), array('placeholder' => 'Date of birth', 'class' => 'form-control')) !!}

                        @error('birthdate')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="ndis_number">{{ Form::label('NDIS number') }}</label>
                        {!! Form::text('ndis_number', old('ndis_number') ? old('ndis_number') : $user->ndis_number, array('placeholder' => 'NDIS number', 'class' => 'form-control')) !!}

                        @error('ndis_number')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="status">{{ Form::label('Status') }}</label>
                        {{ Form::select('status', $statusList, $user->status, array('class'=>'form-control', 'placeholder'=>'Please select ...')) }}

                        @error('status')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
</div>
@stop

@section('css')
<link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
@stop
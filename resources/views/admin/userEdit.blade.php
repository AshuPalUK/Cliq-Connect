@extends('adminlte::page')

@section('title', 'Users')

@section('css')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
@stop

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
                        <label for="birthdate">{{ Form::label('Date of birth') }}</label>
                        {!! Form::text('birthdate', date('m/d/Y', strtotime(old('birthdate') ? old('birthdate') : $user->birthdate)), array('placeholder' => 'Date of birth', 'class' => 'form-control')) !!}

                        @error('birthdate')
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

                    @if(count($user->userSubscription) > 0 )
                    <div class="form-group">
                        <label for="subscription_status">{{ Form::label('Subscription Status') }}</label>
                        {{ Form::select('subscription_status', $subscriptionStatusList, count($user->userSubscription) > 0  ? $user->userSubscription[0]['subscription_status'] : '', array('class'=>'form-control', 'placeholder'=>'Please select ...')) }}

                        @error('subscription_status')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="payment_status">{{ Form::label('Payment Status') }}</label>
                        {{ Form::select('payment_status', $paymentStatus, count($user->userSubscription) > 0  ? $user->userSubscription[0]['payment_status'] : '', array('class'=>'form-control', 'placeholder'=>'Please select ...')) }}

                        @error('subscription_status')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    @endif()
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

@section('js')
<script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

<script>
    $(function() {
        $('input[name="birthdate"]').daterangepicker({
            singleDatePicker: true,
            showDropdowns: true,
            minYear: 1901,
            maxYear: parseInt(moment().format('YYYY'), 10) - 18
        });
    });
</script>
@stop
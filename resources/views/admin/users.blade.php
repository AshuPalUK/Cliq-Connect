@extends('adminlte::page')

@section('title', 'Users')

@section('content_header')
<h1>Users</h1>
@stop

@section('content')
@if(Session::has('message'))
<p class="alert {{ Session::get('alert-class', 'alert-info') }}">{{ Session::get('message') }}</p>
@endif

<table id="usersTable" class="table table-bordered">
    <tr>
        <th>#ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Status</th>
        <th width="280px">Action</th>
    </tr>

    @foreach ($users as $key => $user)
    <tr>
        <td>{{ $user->id }}</td>
        <td>{{ $user->first_name . " " . $user->last_name }}</td>
        <td>{{ $user->email }}</td>
        <td>{{ $user->status != NULL ? $userStatus[$user->status] : "--" }}</td>
        <td>
            <a class="btn btn-info" href="{{ route('admin.users.show',$user->id) }}">View</a>
            <a class="btn btn-primary" href="{{ route('admin.users.edit',$user->id) }}">Edit</a>
        </td>
    </tr>
    @endforeach
</table>

{!! $users->render() !!}
@stop

@section('css')
<link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
@stop
@extends('adminlte::page')

@section('title', 'Users')

@section('content_header')
<h1>Users</h1>
@stop

@section('content')
@if(Session::has('message'))
<p class="alert {{ Session::get('alert-class', 'alert-info') }}">{{ Session::get('message') }}</p>
@endif

<table id="usersTable" class="display table table-bordered">
    <thead>
        <tr>
            <th>#ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($users as $key => $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->first_name . " " . $user->last_name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->status != NULL ? $userStatus[$user->status] : "--" }}</td>
            <td>{{ $user->created_at->format('d-m-Y') }}</td>
            <td>
                <button class="btn btn-info" href="{{ route('admin.users.show',$user->id) }}">View</button>
                <button class="btn btn-primary" href="{{ route('admin.users.edit',$user->id) }}">Edit</button>

                {!! Form::open(array('route' => ['admin.users.destroy', $user->id],'method'=>'DELETE')) !!}
                @csrf
                <button type="submit" class="btn btn-danger">Delete</button>
                {!! Form::close() !!}
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@stop

@section('js')
<script>
    $(document).ready(function() {
        $('#usersTable').DataTable({
            order: [
                [0, 'desc']
            ],
        });
    });
</script>
@stop
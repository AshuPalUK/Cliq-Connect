@extends('adminlte::page')

@section('title', 'Reported users')

@section('content_header')
<h1>Reported users</h1>
@stop

@section('css')
<!-- <style>
    .userNameTd {
        word-break: break-all !important;
    }

    .actionBtns {
        width: 295px !important;
    }
</style> -->
@stop

@section('content')
@if(Session::has('message'))
<p class="alert {{ Session::get('alert-class', 'alert-info') }}">{{ Session::get('message') }}</p>
@endif

<div class="table-responsive">
    <table id="reportUsersTable" class="display table table-bordered">
        <thead>
            <tr>
                <th>#ID</th>
                <th>From user</th>
                <th>To user</th>
                <th>File</th>
                <th>Type</th>
                <th>Reason</th>
                <th>Channel url</th>
                <th>Objectional type</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        </tbody>

    </table>
</div>
@stop

@section('js')
<script>
    $(function() {
        $('#reportUsersTable').DataTable({
            "responsive": true,
            "processing": true,
            "serverSide": true,
            "ajax": {
                "url": "{{route('admin.getReportUsers')}}",
                "dataType": "json",
                "type": "POST",
                "data": {
                    _token: "{{csrf_token()}}"
                }
            },
            "columns": [{
                    "data": "id",
                },
                {
                    "data": "fromUser",
                    "orderable": false
                },
                {
                    "data": "toUser",
                    "orderable": false
                },
                {
                    "data": "file",
                    "orderable": false,
                    "searchable": false
                },
                {
                    "data": "type",
                    "orderable": false
                },
                {
                    "data": "reason"
                },
                {
                    "data": "channelUrl",
                    "orderable": false
                },
                {
                    "data": "objectionalType",
                    "orderable": false,
                    "searchable": false
                },
                {
                    "data": "created_at",
                    "searchable": false
                },
                {
                    "data": "options",
                    "orderable": false,
                    "searchable": false
                }
            ],
            order: [
                [0, 'desc']
            ],
        });
    });
</script>
@stop
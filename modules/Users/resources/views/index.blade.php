@extends('layouts.app')
@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-9">
                    <h1>Users Management</h1>
                </div>
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><b>Department</b></label>
                                        <select class="form-control select2 department-filter" id="department_select"
                                            name="department" aria-invalid="false">
                                            <option value="">
                                                All
                                            </option>
                                            @foreach ($department as $dept)
                                                <option value="{{ $dept->id }}">
                                                    {{ $dept->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><b>Users</b></label>
                                        <select class="form-control select2 user-filter users-data" id="user_select"
                                            name="username" aria-invalid="false">
                                            <option value="">
                                                All
                                            </option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}">
                                                    {{ $user->first_name }} {{ $user->last_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><b>Status</b></label>
                                        <select class="form-control select2" id="status" name="status"
                                            aria-invalid="false">
                                            <option value="">
                                                All
                                            </option>
                                            <option selected value="{{ config('constants.STATUS.ACTIVE') }}">
                                                {{ config('constants.STATUS.ACTIVE') }}
                                            </option>
                                            <option value="{{ config('constants.STATUS.INACTIVE') }}">
                                                {{ config('constants.STATUS.INACTIVE') }}
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <button class="btn btn-primary filter-btn">Filter</button>
                                        <button id="filterreset" class="btn btn-secondary filter-btn">Reset</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <div class="col-12">

                    <div class="card">
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="generate-buttons">
                                @can('create users')
                                    <a id="addNewUserEntry" data-toggle="modal" data-target="#newUserEntry" href="#"
                                        class="btn btn-primary"><i class="fa fa-plus-square"></i>&nbsp;Add New User</a>
                                @endcan
                                @can('export users data')
                                    <button class="btn btn-dark exportData"><i class="fa fa-file-excel"></i>&nbsp;
                                        Export</button>
                                @endcan
                            </div>
                            <table id="user_table" class="table table-striped dt-responsive">
                                <thead>
                                    <tr>
                                        <th>Action</th>
                                        <th>Photo</th>
                                        <th>Name</th>
                                        <th>Department</th>
                                        <th>Contact</th>
                                        <th>Email</th>
                                        <th>Staff Code</th>
                                        <th>Role</th>
                                        <th>Date Of Birth</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr class="search-row">
                                        <th>Action</th>
                                        <th>Photo</th>
                                        <th>Name</th>
                                        <th>Department</th>
                                        <th>Contact</th>
                                        <th>Email</th>
                                        <th>Staff Code</th>
                                        <th>Role</th>
                                        <th>Date Of Birth</th>
                                        <th>Status</th>
                                    </tr>
                                    </thead>
                            </table>
                            <div class="modal" id="newUserEntry" tabindex="-1" role="dialog"
                                aria-labelledby="roleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg salary-o-popup" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h3 id="modeltitle" class="box-title popup-title m-0">Add New Entry</h3>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div id="createContent"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('scripts')
    @if (session()->has('success'))
        <script>
            $(document).ready(function() {
                toastr.success('{{ session()->get('success') }}')
            });
        </script>
    @endif
    <script>
        var usersRoute = {
            index: "{{ route('users.index') }}",
            delete: "{{ route('users.destroy', ':userid') }}",
            export: "{{ route('users.export') }}",
            create: "{{ route('users.create') }}",
            userDetails: "{{ route('users.userDetails', ':id') }}",
        };
        var inactiveUsersRoute = {
            inactiveUserDetails: "{{ route('users.inactiveUserDetails', ':id') }}",
        };

        var documentsRoute = {
            index: "{{ route('documents.index') }}",
            create: "{{ route('documents.create') }}",
            store: "{{ route('documents.store') }}",
            view: "{{ route('inactive-documents.view', [':documentid']) }}",
            download: "{{ route('inactive-documents.download', [':documentid']) }}",
            delete: "{{ route('inactive-documents.destroy', [':documentid']) }}"
        };
    </script>

    <script src="{{ asset(mix('js/page-level-js/users/index.js')) }}"></script>
    <script src="{{ asset(mix('js/page-level-js/documents/index.js')) }}"></script>
    <script src="{{ asset(mix('js/page-level-js/documents/create.js')) }}"></script>
@stop

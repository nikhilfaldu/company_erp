@extends('layouts.app')
@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-9">
                    <h1>Leave Balance</h1>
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
                            <h3 class="box-title popup-title m-0">Filter Data</h3>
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
                                        <select class="select2 users-data" id="filteruser">
                                            <option value="">
                                                All
                                            </option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}">
                                                    {{ $user->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><b>For Year</b></label>
                                        <select class="select2" id="filteryear">
                                            <option value="">
                                                All
                                            </option>
                                            @for ($year = date('Y'); $year > date('Y') - 5; $year--)
                                                <option value="{{ $year }}">
                                                    {{ $year }}
                                                </option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <button id="filterleavebalance" class="btn btn-primary filter-btn">Filter</button>
                                    <button id="filterreset" class="btn btn-secondary filter-btn">Reset</button>
                                </div>
                            </div>
                            <div id="createContentoverview"></div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="card">
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="generate-buttons">
                                @can('create leave balance')
                                    <a id="addleavebalanceEntry" data-toggle="modal" data-target="#newleavebalanceEntry"
                                        href="#" class="btn btn-primary"><i class="fa fa-plus-square"></i>&nbsp; Add New
                                        Leave Balance</a>
                                @endcan
                                @can('export leave balance data')
                                    <button class="btn btn-dark exportData"><i class="fa fa-file-excel"></i>&nbsp;
                                        Export</button>
                                @endcan
                            </div>
                            <table id="leavebalance_table"
                                class="table display  table-striped  table-borderless dt-responsive">
                                <thead>
                                    <tr>
                                        <th class="desktop tablet mobile">Action</th>
                                        <th class="desktop tablet mobile">User Name</th>
                                        <th class="desktop tablet mobile">For Year</th>
                                        <th class="desktop tablet">Leave Name</th>
                                        <th class="desktop tablet">Leave Balance</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr class="search-row">
                                        <th>Action</th>
                                        <th>User Name</th>
                                        <th>For Year</th>
                                        <th>Leave Name</th>
                                        <th>Leave Balance</th>
                                    </tr>
                                </tfoot>
                            </table>
                            <div class="modal" id="newleavebalanceEntry" role="dialog" aria-labelledby="roleModalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h3 id="modeltitle" class="box-title popup-title m-0">Add New Entry</h3>
                                            <button type="button" class="close" data-dismiss="modal"
                                                aria-label="Close">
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
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </section>

    <!-- /.content -->
@endsection
@section('scripts')
    <script>
        var leaveBalanceRoute = {
            index: "{{ route('leavebalance.index') }}",
            create: "{{ route('leavebalance.create') }}",
            edit: "{{ route('leavebalance.edit', ':editdid') }}",
            delete: "{{ route('leavebalance.destroy', ':did') }}",
            export: "{{ route('export-leavebalance') }}",
        };
    </script>
    <script src="{{ asset(mix('js/page-level-js/leavebalance/index.js')) }}"></script>
@endsection

@extends('layouts.app')
@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-9">
                    <h1>Salary Reports</h1>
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
                                @can('export salary increment data')
                                    <button class="btn btn-dark exportData"><i class="fa fa-file-excel"></i>&nbsp;
                                        Export</button>
                                @endcan
                            </div>
                            <table id="Salary_increment_table"
                                class="table display table-striped table-borderless dt-responsive">
                                <thead>
                                    <tr>
                                        <th class="desktop tablet mobile">Action</th>
                                        <th class="desktop tablet mobile">Name</th>
                                        <th class="desktop tablet">Current Salary</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr class="search-row">
                                        <th>Action</th>
                                        <th>Name</th>
                                        <th>Current Salary</th>
                                    </tr>
                                </tfoot>
                            </table>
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
        var salaryIncrementRoute = {
            index: "{{ route('salary-increments.index') }}",
            export: "{{ route('export-salaryincdata') }}",
        };
    </script>
    <script src="{{ asset(mix('js/page-level-js/salaryincrements/index.js')) }}"></script>
@endsection

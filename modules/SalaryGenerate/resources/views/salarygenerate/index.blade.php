@extends('layouts.app')
@section('content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-9">
                <h1>Payroll Reports</h1>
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
                                    <select class="form-control select2 department-filter" id="department_select" name="department" aria-invalid="false">
                                        <option value="">
                                            All
                                        </option>
                                        @foreach($department as $dept)
                                        <option value="{{$dept->id}}">
                                            {{$dept->name}}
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
                                        @foreach($users as $user)
                                        <option value="{{$user->id}}">
                                            {{$user->user}}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label><b>Status</b></label>
                                    <select class="form-control select2" id="status" name="status" aria-invalid="false">
                                        <option value="">
                                            All
                                        </option>
                                        <option selected value="{{config('constants.STATUS.ACTIVE')}}">
                                            {{ config('constants.STATUS.ACTIVE') }}
                                        </option>
                                        <option value="{{config('constants.STATUS.INACTIVE')}}">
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
                <!-- /.card -->
            </div>
            <div class="col-12">

                <div class="card">
                    <!-- /.card-header -->
                    <div class="card-body">
                        <div class="generate-buttons">
                            @can('export salary data')
                            <button class="btn btn-dark exportData"><i class="fa fa-file-excel"></i>&nbsp; Export Detail</button>
                            <button data-toggle="modal" data-target="#exportBankreport" class="btn btn-dark"><i class="fa fa-file-excel"></i>&nbsp; Export Bank Report</button>
                            @endcan
                        </div>
                        <table id="Salary_Generate_table" class="table display table-striped table-borderless dt-responsive">
                            <thead>
                                <tr>
                                    <th class="desktop tablet mobile">Action</th>
                                    <th class="desktop tablet mobile">Name</th>
                                    <th class="desktop tablet">Current Salary</th>
                                    <th class="desktop tablet">Previos Month Status</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr class="search-row">
                                    <th>Action</th>
                                    <th>Name</th>
                                    <th>Current Salary</th>
                                    <th>Previos Month Status</th>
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
@include('SalaryGenerate::salarydetails.modalReport')
@endsection
@section('scripts')
<script>
     var salaryGenerateRoute = {
        index: "{{ route('salary-generate.index') }}",
        export: "{{ route('export-salary-details') }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/salarygenerate/index.js')) }}"></script>
@endsection
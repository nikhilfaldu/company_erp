@extends('layouts.app')
@section('content')


<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-9">
                <h1>First leave approval</h1>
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
                        <h3 class="box-title popup-title m-0">Filter Leave Data</h3>
                        <div class="row">

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label><b>From Date</b></label>
                                    <input class="form-control " placeholder="Select From Date" name="start_date" type="text" readonly id="start_date">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label><b>To Date</b></label>
                                    <input class="form-control " placeholder="Select To Date" name="end_date" type="text" readonly id="end_date">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label><b>Leave Type</b></label>
                                    <select class="form-control select2" id="leave_type" aria-invalid="false">
                                        <option value="">
                                            All
                                        </option>
                                        @foreach($leavetype as $lt)
                                        <option value="{{$lt->id}}">
                                            {{$lt->leave_name}}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label><b>Department</b></label>
                                    <select class="form-control select2 department-filter" id="department_select" name="department" aria-invalid="false">
                                        @can('second leave approval')
                                        <option value="">
                                            All
                                        </option>
                                        @endcan
                                        @foreach($department as $dept)
                                        @if(Auth::user()->can('second leave approval'))
                                        <option value="{{$dept->id}}">
                                            {{$dept->name}}
                                        </option>
                                        @else
                                        <option {{in_array($dept->id, getHeadsDepartment(Auth::id())) ? "selected" : "disabled"}} value="{{$dept->id}}">
                                            {{$dept->name}}
                                        </option>
                                        @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label><b>User Name</b></label>
                                    <select class="select2 users-data" id="filteruser">
                                        <option value="">
                                            All
                                        </option>
                                        @foreach($users as $user)
                                        <option value="{{$user->id}}">
                                            {{$user->first_name}}  {{$user->last_name}}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label><b>Status</b></label>
                                    <select class="form-control select2" id="status" aria-invalid="false">
                                        <option value="">
                                            All
                                        </option>
                                        <option value="{{ config('constants.STATUS.PENDING') }}">
                                            {{ config('constants.STATUS.PENDING') }}
                                        </option>
                                        <option value="{{ config('constants.STATUS.APPROVED') }}">
                                            {{ config('constants.STATUS.APPROVED') }}
                                        </option>
                                        <option value="{{ config('constants.STATUS.REJECT') }}">
                                            {{ config('constants.STATUS.REJECT') }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <button id="filterleaveapptable" class="btn btn-primary filter-btn">Filter</button>
                                    <button id="filterreset" class="btn btn-secondary filter-btn">Reset</button>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">

                <div class="card">
                    <!-- /.card-header -->
                    <div class="card-body">
                        <div class="generate-buttons">
                            <a id="addLeaveEntry" href="{{ route('leaveapply.create' ,['leaveuid' => 'yes']) }}" class="btn btn-primary"><i class="fa fa-plus-square"></i>&nbsp; Create New Leave</a>
                            @can('export leave data')
                            <button class="btn btn-dark exportData"><i class="fa fa-file-excel"></i>&nbsp; Export</button>
                            @endcan
                        </div>
                        <div class="btn-extra">
                            <button value="{{ config('constants.STATUS.APPROVED') }}" disabled title="Approve" class="btn bg-success multipleapproval"><i class="nav-icon fa fa-thumbs-up"></i> Approve All</button>
                            <button value="{{ config('constants.STATUS.REJECT') }}" disabled title="Reject" class="btn bg-danger multipleapproval"><i class="nav-icon fa fa-thumbs-up"></i> Reject All</button>
                        </div>
                        <table id="leaveapproval_table" class="table display table-striped table-borderless dt-responsive">
                            <thead>
                                <tr>
                                    <th>
                                        <div class="custom-control custom-checkbox">
                                            <input class="checkbox-m custom-control-input custom-control-input-success" type="checkbox" id="request-select-all">
                                            <label for="request-select-all" class="custom-control-label"></label>
                                        </div>
                                    </th>
                                    <th class="desktop tablet mobile">Action</th>
                                    <th class="desktop tablet mobile">User Name</th>
                                    <th class="desktop tablet">Leave Type</th>
                                    <th class="desktop tablet mobile">Date</th>
                                    <th class="desktop tablet">Day</th>
                                    <th class="desktop tablet">Reason</th>
                                    <th class="desktop tablet">Status</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr class="search-row">
                                    <th>
                                    </th>
                                    <th class="desktop tablet mobile">Action</th>
                                    <th class="desktop tablet mobile">User Name</th>
                                    <th class="desktop tablet">Leave Type</th>
                                    <th class="desktop tablet mobile">Date</th>
                                    <th class="desktop tablet">Day</th>
                                    <th class="desktop tablet">Reason</th>
                                    <th class="desktop tablet">Status</th>
                                </tr>
                            </tfoot>
                        </table>
                        <div class="modal" id="newLeaveEntry" tabindex="-1" role="dialog" aria-labelledby="roleModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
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
     var firstLeaveRoute = {
        index: "{{ route('firstleaveapproval') }}",
        status: "{{ route('firstleaveapprove',':leaveid') }}",
        multipleapprove: "{{ route('firstmultipleapprove')}}",
        export: "{{ route('export-first-leave')}}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/leaveapproval/firstleave.js')) }}"></script>
@endsection
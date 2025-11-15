@extends('layouts.app')
@section('content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Leave Apply</h3>
            </div>
        </div>
        <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
</div>
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-sm-2">
                <h5 data-toggle="tooltip" data-placement="right" title="Leave balance deduct once your leave approved" style="margin: 28px 0px;">Leave Balance<i class="fa fa-info-circle"></i>:</h5>
            </div>
            @foreach ($leavebalance as $lb)
            <div class="col-12 col-sm-2">
                <div class="info-box bg-light">
                    <div class="info-box-content">
                        <span class="info-box-text text-center text-muted">{{ getLeaveNameById($lb->leave_type_id) }}</span>
                        <span class="info-box-number text-center text-muted mb-0">
                            @if(isset($lb->balance))
                            {{ $lb->balance }}
                            @else
                            Not Assigned
                            @endif
                        </span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <!-- /.card-header -->
                    <div class="card-body">
                        <h3 class="box-title popup-title m-0">Filter Leave Data</h3>
                        <div class="row">
                            <input type="hidden" value="{{ Auth::id() }}" id="filteruser" />
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label><b>From Date</b></label>
                                    <input class="form-control" placeholder="Select From Date" name="start_date" type="text" readonly id="start_date">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label><b>To Date</b></label>
                                    <input class="form-control" placeholder="Select To Date" name="end_date" type="text" readonly id="end_date">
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
                            <a id="addLeaveEntry" href="{{ route('leaveapply.create') }}" class="btn btn-primary"><i class="fa fa-plus-square"></i>&nbsp; Add New Leave</a>
                        </div>
                        <table id="leaveapply_table" class="table display  table-striped  table-borderless dt-responsive">
                            <thead>
                                <tr>
                                    <th class="desktop tablet mobile">Action</th>
                                    <th class="desktop tablet mobile">Leave Date</th>
                                    <th class="desktop tablet">Total Day</th>
                                    <th class="desktop tablet">Leave Type</th>
                                    <th class="desktop tablet">Reason</th>
                                    <th class="desktop tablet">First App. Status</th>
                                    <th class="desktop tablet">Second App. Status</th>
                                    <th class="desktop tablet">Final Status</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr class="search-row">
                                    <th>Action</th>
                                    <th>Leave Date</th>
                                    <th>Total Day</th>
                                    <th>Leave Type</th>
                                    <th>Reason</th>
                                    <th>First App. Status</th>
                                    <th>Second App. Status</th>
                                    <th>Final Status</th>
                                </tr>
                            </tfoot>
                        </table>
                        <div class="modal" id="newLeaveEntry" tabindex="-1" role="dialog" aria-labelledby="roleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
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
                            <!-- /.card-body -->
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
     var LeaveApplyRoute = {
        index: "{{ route('leaveapply.index') }}",
        delete: "{{ route('leaveapply.destroy',':deleteleaveid') }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/leaveapply/index.js')) }}"></script>
@endsection
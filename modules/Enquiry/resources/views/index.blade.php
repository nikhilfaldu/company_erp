@extends('layouts.app')
@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-9">
                <h1>Enquiry</h1>
            </div>
        </div>
    </div>
</div>
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h3 class="box-title popup-title m-0">Filter Enquiry Data</h3>
                        <div class="row">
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
                                    <label><b>Status</b></label>
                                    <select class="form-control select2" id="enq_type" name="enq_type" aria-invalid="false">
                                        <option value="">All</option>
                                        <option value="School">School</option>
                                        <option value="Classes">Classes</option>
                                        <option value="Student">Student</option>
                                    </select>
                                </div>
                            </div>
                            <input id="enq_status" type="hidden" value="{{ config('constants.STATUS.OPEN') }}" />
                            <div class="col-md-3">
                                <div class="form-group">
                                    <button id="filter" type="submit" class="btn btn-primary filter-btn">Filter</button>
                                    <button id="filterreset" class="btn btn-secondary filter-btn">Reset</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary card-outline card-outline-tabs" style="border-top: 0px;">
                    <div class="card-header p-0 pt-1">
                        <ul class="nav nav-tabs nav-justified" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link nav-status" id="closed" data-value="{{ config('constants.STATUS.CLOSED') }}" data-toggle="pill" href="#closed" role="tab">
                                    Closed <span style="background-color: #000000; color: white; border-radius: 50%; width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; font-size: 11.5px; margin-left: 4px;">{{ $statusCounts[config('constants.STATUS.CLOSED')] ?? 0 }}</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active nav-status" id="open" data-value="{{ config('constants.STATUS.OPEN') }}" data-toggle="pill" href="#open" role="tab">
                                    Open <span style="background-color: #000000; color: white; border-radius: 50%; width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; font-size: 11.5px; margin-left: 4px;">{{ $statusCounts[config('constants.STATUS.OPEN')] ?? 0 }}</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link nav-status" id="contacted" data-value="{{ config('constants.STATUS.CONTACTED') }}" data-toggle="pill" href="#contacted" role="tab">
                                    Contacted <span style="background-color: #000000; color: white; border-radius: 50%; width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; font-size: 11.5px; margin-left: 4px;">{{ $statusCounts[config('constants.STATUS.CONTACTED')] ?? 0 }}</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link nav-status" id="enrolled" data-value="{{ config('constants.STATUS.ENROLLED') }}" data-toggle="pill" href="#enrolled" role="tab">
                                    Enrolled <span style="background-color: #000000; color: white; border-radius: 50%; width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; font-size: 11.5px; margin-left: 4px;">{{ $statusCounts[config('constants.STATUS.ENROLLED')] ?? 0 }}</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content" id="custom-tabs-five-tabContent">
                            <div class="generate-buttons">
                                @can('create enquiry')
                                <a id="addEnquiryEntry" data-toggle="modal" data-target="#newEnquiryEntry" class="btn btn-primary">
                                    <i class="fa fa-plus-square"></i> Add New Enquiry
                                </a>
                                @endcan
                                @can('export enquiry data')
                                <button class="btn btn-dark exportData"><i class="fa fa-file-excel"></i>&nbsp; Export</button>
                                @endcan
                            </div>
                            <table id="enquiry_table" class="table display table-striped table-borderless dt-responsive">
                                <thead>
                                    <tr>
                                        <th>Action</th>
                                        <th>Transfer To</th>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Full Name</th>
                                        <th>Contact</th>
                                        <th>School Name/Class Name</th>
                                        <th>Enquiry For</th>
                                        <th class="none">Email</th>
                                        <th class="none">Address</th>
                                        <th class="none">Comment</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr class="search-row">
                                        <th>Action</th>
                                        <th>Transfer To</th>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Full Name</th>
                                        <th>Contact</th>
                                        <th>School Name/Class Name</th>
                                        <th>Enquiry For</th>
                                        <th class="none">Email</th>
                                        <th class="none">Address</th>
                                        <th class="none">Comment</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="modal" id="newEnquiryEntry" role="dialog" aria-labelledby="roleModalLabel" aria-hidden="true">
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
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
@section('scripts')
<script>
    var enquiryRoute = {
        index: "{{ route('enquiry.index') }}",
        create: "{{ route('enquiry.create') }}",
        edit: "{{ route('enquiry.edit',':editdid') }}",
        delete: "{{ route('enquiry.destroy',':enquiryID') }}",
        statusupdate: "{{ route('enquiry.status.update',':editid') }}",
        followups: "{{ route('enquiry.followups.show', ':id') }}",
        export: "{{ route('enquiry.export') }}",
        statusCounts: "{{ route('enquiry.statusCounts') }}"
    };
    var enquiryStatuses = {
        OPEN: "{{ config('constants.STATUS.OPEN') }}",
        CLOSED: "{{ config('constants.STATUS.CLOSED') }}",
        CONTACTED: "{{ config('constants.STATUS.CONTACTED') }}",
        ENROLLED: "{{ config('constants.STATUS.ENROLLED') }}"
    };
</script>
<script src="{{ asset(mix('js/page-level-js/Enquiry/index.js')) }}"></script>
@endsection
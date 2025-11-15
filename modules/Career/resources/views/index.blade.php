@extends('layouts.app')
@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-9">
                <h1>Career Portal</h1>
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
                        <h3 class="box-title popup-title m-0">Filter Career Data</h3>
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
                                    Closed <span style="background-color: #000000; color: white; border-radius: 50%; width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; font-size: 11.5px; margin-left: 4px;">{{ $statusCounts['CLOSED'] ?? 0 }}</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link nav-status" id="rejected" data-value="{{ config('constants.STATUS.REJECTED') }}" data-toggle="pill" href="#rejected" role="tab">
                                    Rejected <span style="background-color: #000000; color: white; border-radius: 50%; width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; font-size: 11.5px; margin-left: 4px;">{{ $statusCounts['REJECTED'] ?? 0 }}</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active nav-status" id="open" data-value="{{ config('constants.STATUS.OPEN') }}" data-toggle="pill" href="#open" role="tab">
                                    Open <span style="background-color: #000000; color: white; border-radius: 50%; width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; font-size: 11.5px; margin-left: 4px;">{{ $statusCounts['OPEN'] ?? 0 }}</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link nav-status" id="shortlisted" data-value="{{ config('constants.STATUS.SHORTLISTED') }}" data-toggle="pill" href="#shortlisted" role="tab">
                                    Shortlisted <span style="background-color: #000000; color: white; border-radius: 50%; width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; font-size: 11.5px; margin-left: 4px;">{{ $statusCounts['SHORTLISTED'] ?? 0 }}</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link nav-status" id="interview" data-value="{{ config('constants.STATUS.INTERVIEW') }}" data-toggle="pill" href="#interview" role="tab">
                                    Interview <span style="background-color: #000000; color: white; border-radius: 50%; width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; font-size: 11.5px; margin-left: 4px;">{{ $statusCounts['INTERVIEW'] ?? 0 }}</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link nav-status" id="offer" data-value="{{ config('constants.STATUS.OFFER') }}" data-toggle="pill" href="#offer" role="tab">
                                    Offer <span style="background-color: #000000; color: white; border-radius: 50%; width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; font-size: 11.5px; margin-left: 4px;">{{ $statusCounts['OFFER'] ?? 0 }}</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link nav-status" id="hired" data-value="{{ config('constants.STATUS.HIRED') }}" data-toggle="pill" href="#hired" role="tab">
                                    Hired <span style="background-color: #000000; color: white; border-radius: 50%; width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; font-size: 11.5px; margin-left: 4px;">{{ $statusCounts['HIRED'] ?? 0 }}</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content" id="custom-tabs-five-tabContent">
                            <div class="generate-buttons">
                                @can('create career')
                                <a id="addCareerEntry" data-toggle="modal" data-target="#newCareerEntry" class="btn btn-primary">
                                    <i class="fa fa-plus-square"></i> Add New Career Entry
                                </a>
                                @endcan
                                @can('export career data')
                                  <button class="btn btn-dark exportData"><i class="fa fa-file-excel"></i>&nbsp; Export</button>
                                @endcan
                            </div>
                            <table id="career_table" class="table display table-striped table-borderless dt-responsive">
                                <thead>
                                    <tr>
                                        <th>Action</th>
                                        <th>Transfer To</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Name</th>
                                        <th>Contact</th>
                                        <th>Email</th>
                                        <th>Job Title</th>
                                        <th>Files</th>
                                        <th>Address</th>
                                        <th>Message</th>
                                        <th>Created At</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr class="search-row">
                                        <th>Action</th>
                                        <th>Transfer To</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Name</th>
                                        <th>Contact</th>
                                        <th>Email</th>
                                        <th>Job Title</th>
                                        <th>Files</th>
                                        <th>Address</th>
                                        <th>Message</th>
                                        <th>Created At</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="modal" id="newCareerEntry" role="dialog" aria-labelledby="roleModalLabel" aria-hidden="true">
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
<script>
    var careerRoute = {
        index: "{{ route('career.index') }}",
        create: "{{ route('career.create') }}",
        edit: "{{ route('career.edit',':editdid') }}",
        delete: "{{ route('career.destroy',':careerID') }}",
        statusupdate: "{{ route('career.status.update', ':editid') }}",
        followups: "{{route('career.followups.show', ':id')}}",
        export: "{{ route('career.export') }}",
        statusHistory: "{{ route('career.statusHistory', ':id') }}",
        careerDetails: "{{ route('career.careerDetails', ':id') }}",
        job_titles: "{{ route('career.job_titles') }}",
        statusCounts: "{{ route('career.statusCounts') }}"
    };
</script>
<script src="{{ asset(mix('js/page-level-js/Career/index.js')) }}"></script>
@endsection
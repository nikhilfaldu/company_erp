@extends('layouts.app')
@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-9">
                <h1>Career Followups ({{ $career->first_name }} {{ $career->middle_name }} {{ $career->last_name }} )</h1>
            </div>
        </div>
    </div>
</div>
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="generate-buttons">
                            <a id="addCareerEntry" data-toggle="modal" data-target="#newCareerFollowUpEntry" class="btn btn-primary">
                                <i class="fa fa-plus-square"></i> Add New Followup
                            </a>
                        </div>
                        <div class="table-responsive">
                            <table id="followp_table" class="table display table-striped table-borderless dt-responsive">
                                <thead>
                                    <tr>
                                        <th>Action</th>
                                        <th>Date</th>
                                        <th>Notes</th>
                                        <th>Created By</th>
                                        <th>Updated By</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr class="search-row">
                                        <th>Action</th>
                                        <th>Date</th>
                                        <th>Notes</th>
                                        <th>Created By</th>
                                        <th>Updated By</th>
                                        <th>Status</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
    </div>
</section>
<div class="modal" id="newCareerFollowUpEntry" role="dialog" aria-labelledby="roleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modeltitle" class="box-title popup-title m-0">Add New Entry</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                @include('Career::followupform')
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
{!! JsValidator::formRequest('Career\Http\Requests\CreateFollowupRequest', '#createfollowup_form') !!}
<script>
    var followupRoute = {
        index: "{{ route('career.followups.show', request()->route('id')) }}",
        store: "{{ route('career.followups.create', request()->route('id')) }}",
        status: "{{ route('career.followups.status.update', ':id') }}",
        delete: "{{ route('career.followups.destroy', ':id') }}",
        edit: "{{ route('career.followups.edit', ':id') }}",
        update: "{{ route('career.followups.update', ':id') }}",
        mainid: "{{ request()->route('id') }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/Career/followups.js')) }}"></script>
@endsection
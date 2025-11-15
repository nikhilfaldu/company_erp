@extends('layouts.app')
@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12 main-title-flex">
                    <h1>Ranndass Enquiry</h1>
                </div>
            </div>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="generate-buttons">
                        @can('create ranndassEnquiry')
                            <a id="addRanndassEnquiryEntry" data-toggle="modal" data-target="#newRanndassEnquiryEntry"
                                href="#" class="btn btn-primary"><i class="fa fa-plus-square"></i> Add New Enquiry</a>
                        @endcan
                        @can('export ranndassEnquiry data')
                            <button class="btn btn-dark exportData"><i class="fa fa-file-excel"></i> Export</button>
                        @endcan
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <table id="ranndassEnquiry_table"
                                class="table display table-striped table-borderless dt-responsive">
                                <thead>
                                    <tr>
                                        <th>Action</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone Number</th>
                                        <th>School Name</th>
                                        <th>Strength</th>
                                        <th>City</th>
                                        <th>Message</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr class="search-row">
                                        <th>Action</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone Number</th>
                                        <th>School Name</th>
                                        <th>Strength</th>
                                        <th>City</th>
                                        <th>Message</th>
                                    </tr>
                                </tfoot>
                            </table>
                            <!-- Modal for Add/Edit Enquiry -->
                            <div class="modal" id="newRanndassEnquiryEntry" role="dialog" aria-labelledby="roleModalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h3 id="modeltitle" class="box-title popup-title m-0">Add New Enquiry</h3>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">×</span>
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
        var ranndassEnquiryRoute = {
            index: "{{ route('ranndass-enquiry.index') }}",
            create: "{{ route('ranndass-enquiry.create') }}",
            store: "{{ route('ranndass-enquiry.store') }}",
            edit: "{{ route('ranndass-enquiry.edit', ':editdid') }}",
            update: "{{ route('ranndass-enquiry.update', ':updatedid') }}",
            delete: "{{ route('ranndass-enquiry.destroy', ':did') }}",
            export: "{{ route('export-ranndass-enquiry') }}",
            sendEmail: "{{ route('ranndass-enquiry.send-email', ':id') }}",
        };
    </script>
    <script src="{{ asset(mix('js/page-level-js/ranndassEnquiry/index.js')) }}"></script>
@endsection
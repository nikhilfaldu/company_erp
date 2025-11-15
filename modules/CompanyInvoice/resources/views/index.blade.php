@extends('layouts.app')
@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12 main-title-flex">
                    <h1>Company Invoice</h1>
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
                            <div class="generate-buttons">
                                @can('create company invoice')
                                    <a id="addInvoiceEntry" data-toggle="modal" data-target="#newInvoiceEntry"
                                        class="btn btn-primary">
                                        <i class="fa fa-plus-square"></i> Add New Company Invoice Entry
                                    </a>
                                @endcan
                                @can('export company invoice data')
                                    <button class="btn btn-dark exportData"><i class="fa fa-file-excel"></i> Export</button>
                                @endcan
                            </div>
                            <table id="invoice_table" class="table display table-striped table-borderless dt-responsive">
                                <thead>
                                    <tr>
                                        <th>Action</th>
                                        <th>Invoice Date</th>
                                        <th>Company Name</th>
                                        <th>Company Address</th>
                                        <th>State</th>
                                        <th>GST No</th>
                                        <th>Pan No</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr class="search-row">
                                        <th>Action</th>
                                        <th>Invoice Date</th>
                                        <th>Company Name</th>
                                        <th>Company Address</th>
                                        <th>State</th>
                                        <th>GST No</th>
                                        <th>Pan No</th>
                                    </tr>
                                </tfoot>
                            </table>
                            <div class="modal" id="newInvoiceEntry" role="dialog" aria-labelledby="roleModalLabel"
                                aria-hidden="true">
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
        var companyInvoicesRoute = {
            index: "{{ route('company-invoice.index') }}",
            create: "{{ route('company-invoice.create') }}",
            delete: "{{ route('company-invoice.destroy', ':did') }}",
            edit: "{{ route('company-invoice.edit', ':id') }}",
            export: "{{ route('export-company-invoice') }}",
        };
    </script>
    <script src="{{ asset(mix('js/page-level-js/CompanyInvoice/index.js')) }}"></script>
@endsection

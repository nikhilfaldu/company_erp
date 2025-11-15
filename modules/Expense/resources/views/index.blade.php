@extends('layouts.app')
@section('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css" />
@endsection
@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-12 main-title-flex">
                <h1>Expenses</h1>
            </div>
        </div>
    </div>
</div>
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <!-- /.card-header -->
                    <div class="card-body">
                        <h3 class="box-title popup-title m-0">Filter Expense Data</h3>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label><b>Expense type </b></label>
                                    <select id="expense_type_filter" class="form-control select2" multiple>
                                        @foreach ($expenseTypes as $value)
                                        <option value="{{ $value->id }}">{{ $value->expense_type }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label><b>Supplier Name </b></label>
                                    <select id="supplier_id_filter" class="form-control select2" multiple>
                                        @foreach ($expenseSupplier as $value)
                                        <option value="{{ $value->id }}">{{ $value->supplier_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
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
            <div class="col-12 col-sm-2 col-md-6">
                <div class="info-box bg-light">
                    <div class="info-box-content">
                        <span class="info-box-text text-center text-muted">Total Credited</span>
                        <span class="info-box-number text-center text-muted mb-0"><span class="badge badge-success totalcredit" style="font-size: 20px"></span></span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-2 col-md-6">
                <div class="info-box bg-light">
                    <div class="info-box-content">
                        <span class="info-box-text text-center text-muted">Total Debited</span>
                        <span class="info-box-number text-center text-muted mb-0"><span class="badge badge-danger totaldebit" style="font-size: 20px"></span></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">

                <div class="card">
                    <div class="card-body">
                        <div class="generate-buttons">
                            @can('export expense data')
                            <button class="btn btn-dark exportData"><i class="fa fa-file-excel"></i>&nbsp; Export</button>
                            @endcan
                        </div>
                        <div class="btn-extra">
                            @can('create expense')
                            <a data-toggle="modal" data-type="Credit" data-target="#newExpenseEntry" href="#" class="btn bg-success addExpenseEntry"><i class="fa fa-plus-square"></i>&nbsp;Add New Credit</a>
                            <a data-toggle="modal" data-type="Debit" data-target="#newExpenseEntry" href="#" class="btn btn-danger addExpenseEntry"><i class="fa fa-plus-square"></i>&nbsp;Add New Debit</a>
                            @endcan
                        </div>
                        <table id="expense_table" class="table display  table-striped  table-borderless dt-responsive">
                            <thead>
                                <tr>
                                    <th>Action</th>
                                    <th>Expense Type</th>
                                    <th>Supplier Name</th>
                                    <th>Invoice No</th>
                                    <th>Payment Date</th>
                                    <th>Credit Amount</th>
                                    <th>Debit Amount</th>
                                    <th>Description</th>
                                    <th>Created By</th>
                                    <th>Payment_mode</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr class="search-row">
                                    <th>Action</th>
                                    <th>Supplier Name</th>
                                    <th>Name</th>
                                    <th>Invoice No</th>
                                    <th>Payment Date</th>
                                    <th>Credit Amount</th>
                                    <th>Debit Amount</th>
                                    <th>Description</th>
                                    <th>Created By</th>
                                    <th>Payment_mode</th>
                                </tr>
                            </tfoot>
                        </table>
                        <div class="modal" id="newExpenseEntry" role="dialog" aria-labelledby="roleModalLabel" aria-hidden="true">
                            <div class="modal-dialog salary-o-popup" role="document">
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>
<script>
     var expenseRoute = {
        index: "{{ route('expense.index') }}",
        create: "{{ route('expense.create') }}",
        delete: "{{ route('expense.destroy',':did') }}",
        edit: "{{ route('expense.edit',':editid') }}",
        export: "{{ route('export-expense') }}",
        invoice: "{{ route('expense.invoice', ':id') }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/Expense/index.js')) }}"></script>
@endsection
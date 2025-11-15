@extends('layouts.app')
@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-12 main-title-flex">
                <h1>Suppliers</h1>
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
                            @can('create expenseSupplier')
                            <a id="addExpenseSupplierEntry" data-toggle="modal" data-target="#newExpenseSupplierEntry" href="#" class="btn btn-primary"><i class="fa fa-plus-square"></i>&nbsp;Add New Supplier</a>
                            @endcan
                            @can('export expenseSupplier data')
                            <button class="btn btn-dark exportData"><i class="fa fa-file-excel"></i>&nbsp; Export</button>
                            @endcan
                        </div>
                        <table id="expenseSupplier_table" class="table display  table-striped  table-borderless dt-responsive">
                            <thead>
                                <tr>
                                    <th>Action</th>
                                    <th>Supplier Name</th>
                                    <th>Contact No 1</th>
                                    <th>Contact No 2</th>
                                    <th>Email</th>
                                    <th>Address</th>
                                    <th>Remarks</th>
                                    <th>Supply Items</th>
                                    <th>Created By</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr class="search-row">
                                    <th>Action</th>
                                    <th>Supplier Name</th>
                                    <th>Contact No 1</th>
                                    <th>Contact No 2</th>
                                    <th>Email</th>
                                    <th>Address</th>
                                    <th>Remarks</th>
                                    <th>Supply Items</th>
                                    <th>Created By</th>
                                </tr>
                            </tfoot>
                        </table>
                        <div class="modal" id="newExpenseSupplierEntry" role="dialog" aria-labelledby="roleModalLabel" aria-hidden="true">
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
     var expenseSupplierRoute = {
        index: "{{ route('expenseSupplier.index') }}",
        create: "{{ route('expenseSupplier.create') }}",
        delete: "{{ route('expenseSupplier.destroy',':did') }}",
        edit: "{{ route('expenseSupplier.edit',':editid') }}",
        export: "{{ route('export-expenseSupplier') }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/ExpenseSupplier/index.js')) }}"></script>
@endsection
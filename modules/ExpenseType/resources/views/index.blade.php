@extends('layouts.app')
@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-12 main-title-flex">
                <h1>ExpenseTypes</h1>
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
                            @can('create expenseType')
                            <a id="addExpenseTypeEntry" data-toggle="modal" data-target="#newExpenseTypeEntry" href="#" class="btn btn-primary"><i class="fa fa-plus-square"></i>&nbsp;Add New ExpenseType</a>
                            @endcan
                            @can('export expenseType data')
                            <button class="btn btn-dark exportData"><i class="fa fa-file-excel"></i>&nbsp; Export</button>
                            @endcan
                        </div>
                        <table id="expenseType_table" class="table display  table-striped  table-borderless dt-responsive">
                            <thead>
                                <tr>
                                    <th>Action</th>
                                    <th>Expense Type</th>
                                    <th>Remarks</th>
                                    <th>Created By</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr class="search-row">
                                    <th>Action</th>
                                    <th>Expense Type</th>
                                    <th>Remarks</th>
                                    <th>Created By</th>
                                </tr>
                            </tfoot>
                        </table>
                        <div class="modal" id="newExpenseTypeEntry" role="dialog" aria-labelledby="roleModalLabel" aria-hidden="true">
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
     var expenseTypeRoute = {
        index: "{{ route('expenseType.index') }}",
        create: "{{ route('expenseType.create') }}",
        delete: "{{ route('expenseType.destroy',':did') }}",
        edit: "{{ route('expenseType.edit',':editid') }}",
        export: "{{ route('export-expenseType') }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/ExpenseType/index.js')) }}"></script>
@endsection
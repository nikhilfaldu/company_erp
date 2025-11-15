@extends('layouts.app')
@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-9">
                <h1>Departments</h1>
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
                        <div class="generate-buttons">
                            @can('create department')
                            <a id="addDepartmentEntry" data-toggle="modal" data-target="#newDepartmentEntry" href="#" class="btn btn-primary"><i class="fa fa-plus-square"></i>&nbsp;Add New Department</a>
                            @endcan
                            @can('export department data')
                            <button class="btn btn-dark exportData"><i class="fa fa-file-excel"></i>&nbsp; Export</button>
                            @endcan
                        </div>
                        <table id="department_table" class="table display  table-striped  table-borderless dt-responsive">
                            <thead>
                                <tr>
                                    <th class="desktop tablet mobile">Action</th>
                                    <th class="desktop tablet mobile">Name</th>
                                    <th class="desktop tablet">Head</th>
                                    <th class="desktop tablet">Created By</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr class="search-row">
                                    <th>Action</th>
                                    <th>Name</th>
                                    <th>Head</th>
                                    <th>Created By</th>
                                </tr>
                            <tfoot>
                        </table>
                        <div class="modal" id="newDepartmentEntry" role="dialog" aria-labelledby="roleModalLabel" aria-hidden="true">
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
 var departmentRoute = {
        index: "{{ route('department.index') }}",
        create: "{{ route('department.create') }}",
        edit: "{{ route('department.edit',':editdid') }}",
        delete: "{{ route('department.destroy',':did') }}",
        export: "{{ route('department.export') }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/department/index.js')) }}"></script>
@endsection
@extends('layouts.app')
@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-9">
                    <h1>Leave Types</h1>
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
                        <div class="card-body">
                            <div class="generate-buttons">
                                @can('create leave type')
                                    <a id="addLeaveTypeEntry" data-toggle="modal" data-target="#newLeaveTypeEntry"
                                        href="#" class="btn btn-primary"><i class="fa fa-plus-square"></i>&nbsp;Add New
                                        Leave Type</a>
                                @endcan
                                @can('export leave type')
                                    <button class="btn btn-dark exportData"><i class="fa fa-file-excel"></i>&nbsp;
                                        Export</button>
                                @endcan
                            </div>
                            <table id="leavetype_table" class="table display table-striped table-borderless dt-responsive">
                                <thead>
                                    <tr>
                                        <th>Action</th>
                                        <th>Leave Name</th>
                                        <th>Max Apply</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr class="search-row">
                                        <th>Action</th>
                                        <th>Leave Name</th>
                                        <th>Max Apply</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="modal" id="newLeaveTypeEntry" role="dialog" aria-labelledby="roleModalLabel" aria-hidden="true">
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
    <!-- /.content -->
@endsection
@section('scripts')
    <script>
        var leaveTypeRoute = {
            index: "{{ route('leavetype.index') }}",
            create: "{{ route('leavetype.create') }}",
            delete: "{{ route('leavetype.destroy', ':did') }}",
            edit: "{{ route('leavetype.edit', ':editdid') }}",
            export: "{{ route('export-leavetype') }}",
        };
    </script>
    <script src="{{ asset(mix('js/page-level-js/leavetype/index.js')) }}"></script>
@endsection

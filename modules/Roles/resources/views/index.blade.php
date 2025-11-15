@extends('layouts.app')
@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-9">
                <h1>Roles Management</h1>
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
                            @can('create role')
                                <a href="{{ route('role.create') }}" class="btn btn-primary"><i class="fa fa-plus-square"></i>&nbsp; Add New Role</a>
                            @endcan
                            @can('export role data')
                            <button class="btn btn-dark exportData"><i class="fa fa-file-excel"></i>&nbsp; Export</button>
                            @endcan
                        </div>
                        <table id="role_table" class="table display table-striped table-borderless dt-responsive">
                            <thead>
                                <tr>
                                    <th>Action</th>
                                    <th>Role Name</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr class="search-row">
                                    <th>Action</th>
                                    <th>Role Name</th>
                                </tr>
                            </tfoot>
                        </table>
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
@if(session()->has('success'))
<script>
    $(document).ready(function() {
        toastr.success('{{ session()->get("success") }}')
    });
</script>
@endif
<script>
     var roleRoute = {
        index: "{{ route('role.index') }}",
        delete: "{{ route('role.destroy',':roleid') }}",
        export: "{{ route('export-role') }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/role/index.js')) }}"></script>
@endsection
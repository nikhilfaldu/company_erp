@extends('layouts.app')
@section('content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-9">
                <h1>Job Details</h1>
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
                            @can('create job')
                                <a id="addjobEntry" data-toggle="modal" data-target="#newJobEntry" class="btn btn-primary"><i class="fa fa-plus-square"></i>&nbsp; Add New Job</a>
                            </a>
                            @endcan
                        </div>
                        <table id="job_table" class="table display  table-striped  table-borderless dt-responsive">
                            <thead>
                                <tr>
                                    <th>Action</th>
                                    <th>Job Title</th>
                                    <th>Description</th>
                                    <th>Created By</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr class="search-row">
                                    <th>Action</th>
                                    <th>Job Title</th>
                                    <th>Description</th>
                                    <th>Created By</th>
                                </tr>
                            </tfoot>
                        </table>
                        <div class="modal" id="newJobEntry" tabindex="-1" role="dialog" aria-labelledby="roleModalLabel" aria-hidden="true">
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
     var jobsRoute = {
        index: "{{ route('job.index') }}",
        create: "{{ route('job.create') }}",
        edit: "{{ route('job.edit',':editdid') }}",
        store: "{{ route('job.store') }}",
        delete: "{{ route('job.destroy',':jobid') }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/Job/index.js')) }}"></script>
<script src="{{ asset('plugins/ckeditor/ckeditor.js') }}"></script>

@endsection
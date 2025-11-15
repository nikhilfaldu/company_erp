@extends('layouts.app')
@section('content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-9">
                <h1>Circulars</h1>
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
                            <a id="addCircularEntry" data-toggle="modal" data-target="#newCircularEntry" href="#" class="btn btn-primary"><i class="fa fa-plus-square"></i>&nbsp; Add New Circular</a>
                        </div>
                        <table id="circular_table" class="table display  table-striped  table-borderless dt-responsive">
                            <thead>
                                <tr>
                                    <th>Action</th>
                                    <th>Title</th>
                                    <th>File</th>
                                    <th>Created By</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr class="search-row">
                                    <th>Action</th>
                                    <th>Title</th>
                                    <th>File</th>
                                    <th>Created By</th>
                                </tr>
                            </tfoot>
                        </table>
                        <div class="modal" id="newCircularEntry" tabindex="-1" role="dialog" aria-labelledby="roleModalLabel" aria-hidden="true">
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
     var circularsRoute = {
        index: "{{ route('circulars.index') }}",
        create: "{{ route('circulars.create') }}",
        delete: "{{ route('circulars.destroy',':circularid') }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/circulars/index.js')) }}"></script>
@endsection
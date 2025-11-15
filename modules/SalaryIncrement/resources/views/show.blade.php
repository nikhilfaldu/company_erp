@extends('layouts.app')
@section('content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-12 main-title-flex">
                <h1>Salary Increment ({{$user->first_name}} {{$user->name_name}})</h1>
                <a href="{{ route('salary-increments.index') }}" class="btn btn-primary"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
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
                            <a id="addnewSalaryIncrementEntry" data-toggle="modal" data-target="#newSalaryIncrementEntry" href="#" class="btn btn-primary"><i class="fa fa-plus-square"></i>&nbsp; Add Increment</a>
                        </div>
                        <table id="Salary_increment_user_table" class="table display table-striped table-borderless dt-responsive">
                            <thead>
                                <tr>
                                    <th>Action</th>
                                    <th>Salary</th>
                                    <th>Effective Date</th>
                                    <th>Description</th>
                                    <th>Created By</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr class="search-row">
                                    <th>Action</th>
                                    <th>Salary</th>
                                    <th>Effective Date</th>
                                    <th>Description</th>
                                    <th>Created By</th>
                                </tr>
                            </tfoot>
                        </table>
                        <div class="modal" id="newSalaryIncrementEntry" tabindex="-1" role="dialog" aria-labelledby="roleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h3 id="modeltitle" class="box-title popup-title m-0">Delete Entry</h3>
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
     var showsalaryIncrementRoute = {
        index: "{{ route('salary-increments.show', $user->id) }}",
        create: "{{ route('salary-increments.create') }}",
        delete: "{{ route('salary-increments.destroy',':deletesalaryincid') }}",
        edit: "{{ route('salary-increments.edit',':editid') }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/salaryincrements/show.js')) }}"></script>
@endsection
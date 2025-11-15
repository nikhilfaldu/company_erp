@extends('layouts.app')
@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3>Leave Apply</h3>
            </div>
        </div>
        <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
</div>
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-default">
                    <div class="card-body">
                        {!! Form::open(['route' => 'leaveapply.store','id'=>'createleaveapply_form']) !!}
                        @include('StaffLeaveApply::fields')
                        {!! Form::close() !!}
                    </div>
                </div>
                <div id="ajaxtimetable"></div>
                <div class="modal" id="newCTEntry" role="dialog" aria-labelledby="roleModalLabel" aria-hidden="true">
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
            <!-- /.card -->
        </div>
    </div>
    </div>
</section>
@endsection
@section('scripts')
{!! JsValidator::formRequest('StaffLeaveApply\Http\Requests\CreateLeaveApplyRequest', '#createleaveapply_form') !!}
<script>
     var createLeaveApplyRoute = {
        store: "{{ route('leaveapply.store') }}",
    };

    var disabledaysArr =  {!! json_encode($disableholiday) !!};
</script>
<script src="{{ asset(mix('js/page-level-js/leaveapply/create.js')) }}"></script>
@endsection
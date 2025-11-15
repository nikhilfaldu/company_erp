<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::model($data, ['id' => 'editleavebalance_form', 'route' => ['leavebalance.update', $data->id]]) !!}
                    @foreach ($leaveTypes as $leaveType)
                        @if ($data->leave_type_id == $leaveType->id)
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label($leaveType->leave_name, strtoupper($leaveType->leave_name) . ' *', ['class' => 'form-label']) !!}
                                    {!! Form::text($leaveType->leave_name, $data->balance, [
                                        'class' => 'form-control ' . ($errors->has($leaveType->leave_name) ? 'is-invalid' : ''),
                                        'placeholder' => 'Enter ' . $leaveType->leave_name,
                                        'required' => true,
                                    ]) !!}
                                    {!! $errors->first($leaveType->leave_name, '<span class="error invalid-feedback">:message</span>') !!}
                                </div>
                            </div>
                        @endif
                    @endforeach
                    <div class="col-md-12">
                        {!! Form::submit('Submit', ['id' => 'savedepartment', 'class' => 'btn btn-primary']) !!}
                        <button data-dismiss="modal" class="btn btn-secondary ml-2">Cancel </button>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
    </div>
</section>
<script>
    var editLeaveBalanceRoute = {
        update: "{{ route('leavebalance.update', $data->id) }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/leavebalance/edit.js')) }}"></script>

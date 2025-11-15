<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('leave_name', 'Leave Name *',['class' => 'form-label']) !!}
            {!! Form::text('leave_name', null, ['class' => 'form-control','placeholder' => 'Enter Leave Name']) !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('max_apply', 'Max Apply *',['class' => 'form-label']) !!}
            {!! Form::text('max_apply', null, ['id' => 'event_date','placeholder'=>'Enter Max Apply','class' => 'form-control']) !!}
        </div>
    </div>
    {!! Form::submit('Submit', ['id'=>'saveevent','class' => 'btn btn-primary']) !!}
    <button data-dismiss="modal" class="btn btn-secondary ml-2">Cancel </button>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('event_name', 'Event Name *',['class' => 'form-label']) !!}
            {!! Form::text('event_name', null, ['class' => 'form-control','placeholder' => 'Enter Event Name']) !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('date', 'Event Date *',['class' => 'form-label']) !!}
            {!! Form::text('date', null, ['id' => 'event_date','placeholder'=>'Enter Event Date','class' => 'form-control','readonly']) !!}
        </div>
    </div>
    {!! Form::submit('Submit', ['id'=>'saveevent','class' => 'btn btn-primary']) !!}
    <button data-dismiss="modal" class="btn btn-secondary ml-2">Cancel </button>
</div>
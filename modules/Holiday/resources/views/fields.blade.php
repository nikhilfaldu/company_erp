<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('holiday_name', 'Holiday Name *',['class' => 'form-label']) !!}
            {!! Form::text('holiday_name', null, ['class' => 'form-control','placeholder' => 'Enter Holiday Name']) !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('date', 'Holiday Date *',['class' => 'form-label']) !!}
            {!! Form::text('date', null, ['id' => 'holiday_date','placeholder'=>'Enter Holiday Date','class' => 'form-control','readonly']) !!}
        </div>
    </div>
    {!! Form::submit('Submit', ['id'=>'saveholiday','class' => 'btn btn-primary']) !!}
    <button data-dismiss="modal" class="btn btn-secondary ml-2">Cancel </button>
</div>
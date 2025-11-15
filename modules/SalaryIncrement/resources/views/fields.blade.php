<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('effective_date', 'Effective Date *',['class' => 'form-label']) !!}
            {!! Form::text('effective_date', null, ['readonly','class' => 'form-control datepicker'.($errors->has('effective_date') ? 'is-invalid':''),'placeholder'=>'Enter Effective Date']) !!}
            {!! $errors->first('effective_date','<span class="error invalid-feedback">:message</span>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('salary', 'Salary *',['class' => 'form-label']) !!}
            {!! Form::text('salary', null, ['class' => 'form-control '.($errors->has('salary') ? 'is-invalid':''),'placeholder'=>'Enter Increment Salary']) !!}
            {!! $errors->first('salary','<span class="error invalid-feedback">:message</span>') !!}
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            {!! Form::label('description', 'Salary Description',['class' => 'form-label']) !!}
            {!! Form::text('description', null, ['class' => 'form-control '.($errors->has('description') ? 'is-invalid':''),'placeholder'=>'Enter Increment Salary Description']) !!}
            {!! $errors->first('description','<span class="error invalid-feedback">:message</span>') !!}
        </div>
    </div>
    {!! Form::submit('Submit', ['id'=>'saveincrement','class' => 'btn btn-primary']) !!}
    <button data-dismiss="modal" class="btn btn-secondary ml-2">Cancel </button>
</div>
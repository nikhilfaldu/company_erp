<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            {!! Form::label('year_name', 'Year Name *',['class' => 'form-label']) !!}
            {!! Form::text('year_name', null, ['id' => 'year_name','placeholder'=>'Enter Year Name *','class' => 'form-control']) !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('start_date', 'Start Date *',['class' => 'form-label']) !!}
            {!! Form::text('start_date', null, ['id' => 'start_date','placeholder'=>'Enter Start Date','class' => 'form-control', 'readonly']) !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('end_date', 'End Date *',['class' => 'form-label']) !!}
            {!! Form::text('end_date', null,
                ['id' => 'end_date','placeholder'=>'Enter End Date','class' => 'form-control', 'readonly'])
            !!}
        </div>
    </div>
    <div class="col-md-12">
        {!! Form::submit('Submit', ['id'=>'savecareer','class' => 'btn btn-primary']) !!}
        <a href="{{ url()->previous() }}" class="btn btn-secondary ml-2">Cancel</a>
    </div>
</div>
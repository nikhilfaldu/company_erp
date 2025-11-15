<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('school_name', 'School Name *',['class' => 'form-label']) !!}
            {!! Form::text('school_name', null, ['class' => 'form-control','placeholder' => 'Enter School Name']) !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('subdomain', 'Subdomain *',['class' => 'form-label']) !!}
            {!! Form::text('subdomain', null, ['class' => 'form-control','placeholder' => 'Enter Subdomain Name']) !!}
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            {!! Form::label('address', 'Address *',['class' => 'form-label']) !!}
            {!! Form::text('address', null, ['class' => 'form-control','placeholder' => 'Enter Address']) !!}
        </div>
    </div>
    {!! Form::submit('Submit', ['id'=>'saveevent','class' => 'btn btn-primary']) !!}
    <button data-dismiss="modal" class="btn btn-secondary ml-2">Cancel </button>
</div>
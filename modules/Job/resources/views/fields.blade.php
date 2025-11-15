<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            {!! Form::label('job_title', 'Job Title *',['class' => 'form-label']) !!}
            {!! Form::text('job_title', null, ['class' => 'form-control' ,'placeholder'=>'Enter Job Title']) !!}
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            {!! Form::label('short_description', 'Short Description *',['class' => 'form-label']) !!}
            {!! Form::text('short_description', null, ['class' => 'form-control', 'id' => 'short_description' ,'placeholder'=>'Enter Short Description']) !!}
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            {!! Form::label('description', 'Job Description *',['class' => 'form-label']) !!}
            {!! Form::textarea('description', null, [
                'class' => 'form-control editor',
                'placeholder' => 'Enter Job Description'
            ]) !!}
        </div>
    </div>
    
    {!! Form::submit('Submit', ['id'=>'savejobs','class' => 'btn btn-primary']) !!}
    <button data-dismiss="modal" class="btn btn-secondary ml-2">Cancel </button>
</div>
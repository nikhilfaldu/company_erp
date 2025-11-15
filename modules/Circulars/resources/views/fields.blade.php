<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            {!! Form::label('title', 'Circular Title *',['class' => 'form-label']) !!}
            {!! Form::text('title', null, ['class' => 'form-control' ,'placeholder'=>'Enter Circular Title']) !!}
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            {!! Form::label('file', 'Circular File (PDF Only) *',['class' => 'form-label']) !!}
            <br/>
            {!! Form::file('file', null, ['class' => 'form-control']) !!}
        </div>
    </div>
    {!! Form::submit('Submit', ['id'=>'savecirculars','class' => 'btn btn-primary']) !!}
    <button data-dismiss="modal" class="btn btn-secondary ml-2">Cancel </button>
</div>
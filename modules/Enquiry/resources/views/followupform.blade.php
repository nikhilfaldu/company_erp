    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        {!! Form::open(['id'=>'createfollowup_form']) !!}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    {!! Form::label('notes', 'Notes *',['class' => 'form-label']) !!}
                                    {!! Form::textarea('notes', null, ['id' => 'notes','placeholder'=>'Enter Notes','class' => 'form-control', 'rows' => '3']) !!}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('date', 'Date *',['class' => 'form-label']) !!}
                                    {!! Form::text('date', null,
                                    ['id' => 'date','placeholder'=>'Enter date','class' => 'form-control datepicker', 'readonly'])!!}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('time', 'Time *',['class' => 'form-label']) !!}
                                    {!! Form::text('time', null, ['id' => 'time','placeholder'=>'Enter Time','class' => 'form-control timepicker']) !!}
                                </div>
                            </div>
                            {!! Form::submit('Submit', ['id'=>'saveenquiry','class' => 'btn btn-primary']) !!}
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
    </div>
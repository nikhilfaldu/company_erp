<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::open(['route' => ['addUserShifts', $users->id], 'id' => 'createusersShifts_form']) !!}
                    <div class="col-md-12">
                        <div class="form-group">
                            {!! Form::label('shift_start_time', 'Shift Start Time *', ['class' => 'form-label']) !!}
                            {!! Form::text('shift_start_time', $users->getShifts->shift_start_time, [
                                'class' => 'form-control',
                                'placeholder' => 'Select Shift Start Time',
                            ]) !!}
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            {!! Form::label('shift_end_time', 'Shift End Time *', ['class' => 'form-label']) !!}
                            {!! Form::text('shift_end_time', $users->getShifts->shift_end_time, ['class' => 'form-control', 'placeholder' => 'Select Shift End Time']) !!}
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            {!! Form::label('shift_half_time', 'Shift Half Time *', ['class' => 'form-label']) !!}
                            {!! Form::text('shift_half_time', $users->getShifts->shift_half_time, ['class' => 'form-control', 'placeholder' => 'Select Shift Half Time']) !!}
                        </div>
                    </div>
                    {!! Form::submit('Save', ['id' => 'saveShifts', 'class' => 'btn btn-primary']) !!}
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
</section>

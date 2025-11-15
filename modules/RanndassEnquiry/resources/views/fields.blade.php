<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('first_name', 'First Name *', ['class' => 'form-label']) !!}
            {!! Form::text('first_name', null, ['class' => 'form-control', 'placeholder' => 'Enter First Name']) !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('last_name', 'Last Name *', ['class' => 'form-label']) !!}
            {!! Form::text('last_name', null, ['class' => 'form-control', 'placeholder' => 'Enter Last Name']) !!}
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('email', 'Email *', ['class' => 'form-label']) !!}
            {!! Form::email('email', null, ['class' => 'form-control', 'placeholder' => 'Enter Email']) !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('phone', 'Phone *', ['class' => 'form-label']) !!}
            {!! Form::text('phone', null, ['class' => 'form-control', 'placeholder' => 'Enter Phone Number']) !!}
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            {!! Form::label('school_name', 'School Name *', ['class' => 'form-label']) !!}
            {!! Form::text('school_name', null, ['class' => 'form-control', 'placeholder' => 'Enter School Name']) !!}
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('students_strength', 'Students Strength *', ['class' => 'form-label']) !!}
            {!! Form::number('students_strength', null, [
                'class' => 'form-control',
                'placeholder' => 'Enter Students Strength',
            ]) !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('city', 'City *', ['class' => 'form-label']) !!}
            {!! Form::text('city', null, ['class' => 'form-control', 'placeholder' => 'Enter City']) !!}
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            {!! Form::label('about', 'Message *', ['class' => 'form-label']) !!}
            {!! Form::textarea('about', null, ['class' => 'form-control', 'placeholder' => 'Enter Message', 'rows' => 3]) !!}
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        {!! Form::submit('Submit', ['id' => 'saveRanndassEnquiry', 'class' => 'btn btn-primary']) !!}
        <button data-dismiss="modal" class="btn btn-secondary ml-2">Cancel</button>
    </div>
</div>

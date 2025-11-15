<div class="row">
    <div class="col-md-6">

        <div class="form-group">
            {!! Form::label('type', 'Select Type *', ['class' => 'form-label']) !!}
            {!! Form::select(
                'type',
                ['' => 'Select Type', 'School' => 'School', 'Classes' => 'Classes', 'Student' => 'Student'],
                null,
                ['class' => 'form-control select2', 'id' => 'type'],
            ) !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('first_name', 'First Name *', ['class' => 'form-label']) !!}
            {!! Form::text('first_name', null, [
                'id' => 'first_name',
                'placeholder' => 'Enter First Name',
                'class' => 'form-control',
            ]) !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('middle_name', 'Middle Name *', ['class' => 'form-label']) !!}
            {!! Form::text('middle_name', null, [
                'id' => 'middle_name',
                'placeholder' => 'Enter Middle Name',
                'class' => 'form-control',
            ]) !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('last_name', 'Last Name *', ['class' => 'form-label']) !!}
            {!! Form::text('last_name', null, [
                'id' => 'last_name',
                'placeholder' => 'Enter Last Name',
                'class' => 'form-control',
            ]) !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('contact_number', 'Contact no *', ['class' => 'form-label']) !!}
            {!! Form::text('contact_number', null, [
                'id' => 'contact_number',
                'placeholder' => 'Enter Contact no',
                'class' => 'form-control',
            ]) !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('email', 'Email', ['class' => 'form-label']) !!}
            {!! Form::text('email', null, ['id' => 'email', 'placeholder' => 'Enter Email', 'class' => 'form-control']) !!}
        </div>
    </div>
    <div class="col-md-6 d-none" id="school-name-field">
    <div class="form-group">
        {!! Form::label('school_name', 'School Name *', ['class' => 'form-label']) !!}
        {!! Form::text('school_name', null, [
            'id' => 'school_name',
            'placeholder' => 'Enter School Name',
            'class' => 'form-control',
        ]) !!}
    </div>
</div>

<div class="col-md-6 d-none" id="class-name-field">
    <div class="form-group">
        {!! Form::label('class_name', 'Class Name *', ['class' => 'form-label']) !!}
        {!! Form::text('class_name', null, [
            'id' => 'class_name',
            'placeholder' => 'Enter Class Name',
            'class' => 'form-control',
        ]) !!}
    </div>
</div>
<div class="col-md-6 d-none" id="enquiry_for-field">
    <div class="form-group">
        {!! Form::label('enquiry_for', 'Enquiry For *', ['class' => 'form-label']) !!}
        {!! Form::select(
            'enquiry_for',
            ['' => 'Select Enquiry For', 'RannDass' => 'RannDass', 'Uest.in' => 'Uest.in', 'Promotional' => 'Promotional'],
            null,
            ['class' => 'form-control select2', 'id' => 'enquiry_for'],
        ) !!}
    </div>
</div>
    <div class="col-md-12">
        <div class="form-group">
            {!! Form::label('address', 'Address', ['class' => 'form-label']) !!}
            {!! Form::textarea('address', null, [
                'id' => 'address',
                'placeholder' => 'Enter Address',
                'class' => 'form-control',
                'rows' => '3',
            ]) !!}
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            {!! Form::label('comment', 'Comment', ['class' => 'form-label']) !!}
            {!! Form::textarea('comment', null, [
                'id' => 'comment',
                'placeholder' => 'Enter Comment',
                'class' => 'form-control',
                'rows' => '3',
            ]) !!}
        </div>
    </div>
    @if (isset($data))
        <input type="hidden" id="classroom_val" value="{{ $data->classroom }}" />
    @endif
    <div class="col-md-12">
        {!! Form::submit('Submit', ['id' => 'saveenquiry', 'class' => 'btn btn-primary']) !!}
        <button data-dismiss="modal" class="btn btn-secondary ml-2">Cancel</button>
    </div>
</div>

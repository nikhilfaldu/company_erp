<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            {!! Form::label('first_name', 'First Name *', ['class' => 'form-label']) !!}
            {!! Form::text('first_name', null, [
                'id' => 'first_name',
                'placeholder' => 'Enter First Name',
                'class' => 'form-control',
            ]) !!}
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            {!! Form::label('middle_name', 'Middle Name *', ['class' => 'form-label']) !!}
            {!! Form::text('middle_name', null, [
                'id' => 'middle_name',
                'placeholder' => 'Enter Middle Name',
                'class' => 'form-control',
            ]) !!}
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            {!! Form::label('last_name', 'Last Name *', ['class' => 'form-label']) !!}
            {!! Form::text('last_name', null, [
                'id' => 'last_name',
                'placeholder' => 'Enter Last Name',
                'class' => 'form-control',
            ]) !!}
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            {!! Form::label('contact_number', 'Contact No *', ['class' => 'form-label']) !!}
            {!! Form::text('contact_number', null, [
                'id' => 'contact_number',
                'placeholder' => 'Enter Contact No',
                'class' => 'form-control',
            ]) !!}
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            {!! Form::label('email', 'Email *', ['class' => 'form-label']) !!}
            {!! Form::text('email', null, ['id' => 'email', 'placeholder' => 'Enter Email', 'class' => 'form-control']) !!}
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            {!! Form::label('date', 'Application Date *', ['class' => 'form-label']) !!}
            {!! Form::text('date', null, [
                'id' => 'date',
                'placeholder' => 'Select Date',
                'class' => 'form-control datepicker',
                'readonly',
            ]) !!}
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            {!! Form::label('title', 'Job Title *', ['class' => 'form-label']) !!}
            {!! Form::select('title', [], null, [
                'class' => 'form-control',
                'id' => 'job_title',
                'placeholder' => 'Select Job Title',
                'data-selected' => old('title', isset($data) ? $data->title : ''),
            ]) !!}
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            {!! Form::label('date_of_birth', 'Date of Birth', ['class' => 'form-label']) !!}
            {!! Form::text('date_of_birth', null, [
                'id' => 'date_of_birth',
                'placeholder' => 'Select Date of Birth',
                'class' => 'form-control datepicker',
                'readonly',
            ]) !!}
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            {!! Form::label('marital_status', 'Marital Status', ['class' => 'form-label']) !!}
            {!! Form::select(
                'marital_status',
                [
                    '' => 'Select Marital Status',
                    'Single' => 'Single',
                    'Married' => 'Married',
                ],
                null,
                ['class' => 'form-control'],
            ) !!}
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            {!! Form::label('college_name', 'College Name', ['class' => 'form-label']) !!}
            {!! Form::text('college_name', null, [
                'id' => 'college_name',
                'placeholder' => 'Enter College Name',
                'class' => 'form-control',
            ]) !!}
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            {!! Form::label('qualification', 'Latest Qualification', ['class' => 'form-label']) !!}
            {!! Form::text('qualification', null, [
                'id' => 'qualification',
                'placeholder' => 'Enter Qualification (e.g., B.Sc)',
                'class' => 'form-control',
            ]) !!}
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            {!! Form::label('specialization', 'Specialization', ['class' => 'form-label']) !!}
            {!! Form::text('specialization', null, [
                'id' => 'specialization',
                'placeholder' => 'Enter Specialization',
                'class' => 'form-control',
            ]) !!}
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            {!! Form::label('hobbies', 'Hobbies', ['class' => 'form-label']) !!}
            {!! Form::text('hobbies', null, [
                'id' => 'hobbies',
                'placeholder' => 'Enter Hobbies',
                'class' => 'form-control',
            ]) !!}
        </div>
    </div>
    <div class="col-md-12 mt-3">
        <h5>Work Experience Details</h5>
    </div>
    <div class="card-body">
        <div class="form-group">
            <div class="table-responsive">
                <table id="work_experience_table" class="table table-bordered text-center w-100">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>Work Experience</th>
                            <th>Previous Company</th>
                            <th>Start Duration</th>
                            <th>End Duration</th>
                            <th>Designation</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (isset($data) && $data->experienceDetails)
                            @foreach ($data->experienceDetails as $exp)
                                <tr id="row_{{ $exp->id }}">
                                    <td>
                                        {!! Form::text('work_experience[]', $exp->work_experience, [
                                            'class' => 'form-control w-100 px-2',
                                            'placeholder' => 'Enter Work Experience (e.g., 5 years)',
                                        ]) !!}
                                        {!! Form::hidden('experience_ids[]', $exp->id) !!}
                                    </td>
                                    <td>{!! Form::text('previous_company[]', $exp->previous_company, [
                                        'class' => 'form-control w-100 px-2',
                                        'placeholder' => 'Enter Previous Company',
                                    ]) !!}</td>
                                    <td>{!! Form::text('start_duration[]', $exp->start_duration, [
                                        'class' => 'form-control datepicker w-100 px-2',
                                        'readonly',
                                        'placeholder' => 'Enter Start Duration (e.g., 2018)',
                                    ]) !!}</td>
                                    <td>{!! Form::text('end_duration[]', $exp->end_duration, [
                                        'class' => 'form-control datepicker w-100 px-2',
                                        'readonly',
                                        'placeholder' => 'Enter End Duration (e.g., 2020)',
                                    ]) !!}</td>
                                    <td>{!! Form::text('designation[]', $exp->designation, [
                                        'class' => 'form-control w-100 px-2',
                                        'placeholder' => 'Enter Designation',
                                    ]) !!}</td>
                                    <td><button type="button" class="deleteEducationEntry btn btn-dark" title="Delete"
                                            data-deleteeventid="{{ $exp->id }}"><i
                                                class="fa fa-trash text-white"></i></button></td>
                                </tr>
                            @endforeach
                        @endif
                        <tr class="new-row ">
                            <td>
                                {!! Form::text('work_experience[]', null, [
                                    'class' => 'form-control w-100 px-2  d-flex gap-2',
                                    'placeholder' => 'Enter Work Experience (e.g., 5 years)',
                                ]) !!}
                                {!! Form::hidden('experience_ids[]', null) !!}
                            </td>
                            <td>{!! Form::text('previous_company[]', null, [
                                'class' => 'form-control w-100 px-2',
                                'placeholder' => 'Enter Previous Company',
                            ]) !!}</td>
                            <td>{!! Form::text('start_duration[]', null, [
                                'class' => 'form-control datepicker w-100 px-2',
                                'readonly',
                                'placeholder' => 'Enter Start Duration (e.g., 2018)',
                            ]) !!}</td>
                            <td>{!! Form::text('end_duration[]', null, [
                                'class' => 'form-control datepicker w-100 px-2',
                                'readonly',
                                'placeholder' => 'Enter End Duration (e.g., 2020)',
                            ]) !!}</td>
                            <td>{!! Form::text('designation[]', null, [
                                'class' => 'form-control w-100 px-2',
                                'placeholder' => 'Enter Designation',
                            ]) !!}</td>
                            <td>
                                <button type="button" name="add_work_exp" id="add_work_exp" class="btn btn-dark">
                                    <i class="fa fa-plus text-white"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            {!! Form::label('current_salary', 'Current Salary', ['class' => 'form-label']) !!}
            {!! Form::number('current_salary', null, [
                'id' => 'current_salary',
                'placeholder' => 'Enter Current Salary',
                'class' => 'form-control',
                'step' => '0.01',
            ]) !!}
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            {!! Form::label('expected_salary', 'Expected Salary', ['class' => 'form-label']) !!}
            {!! Form::number('expected_salary', null, [
                'id' => 'expected_salary',
                'placeholder' => 'Enter Expected Salary',
                'class' => 'form-control',
                'step' => '0.01',
            ]) !!}
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            {!! Form::label('upload_file', 'Upload File (PDF Only) *', ['class' => 'form-label fw-bold']) !!}
            <br />
            {!! Form::file('upload_file', ['class' => 'form-control']) !!}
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
            {!! Form::label('message', 'Which skill area you help the company grow ?', ['class' => 'form-label']) !!}
            {!! Form::textarea('message', null, [
                'id' => 'message',
                'placeholder' => 'Enter Message',
                'class' => 'form-control',
                'rows' => '3',
            ]) !!}
        </div>
    </div>
    <div class="col-md-12">
        {!! Form::submit('Submit', ['id' => 'savecareer', 'class' => 'btn btn-primary']) !!}
        <button data-dismiss="modal" class="btn btn-secondary ml-2">Cancel</button>
    </div>
</div>

<script>
    var experienceRoute = {
        delete: "{{ route('career.deleteExperienceDetail', ':did') }}",
    };
</script>

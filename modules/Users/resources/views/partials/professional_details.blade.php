<div class="row">
    <div class="col-md-12">
        {!! Form::open(['route' => ['users.updateProfessionalDetails', $users->id], 'method' => 'PUT', 'id'=>'professionalDetailsForm']) !!}
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Professional Details</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <strong>Joining Date</strong>
                    {!! Form::text('joining_date', $users->details->joining_date, ['class' => 'form-control datepicker', 'readonly', 'id'=>'joining_date']) !!}
                </div>
                <hr>
                <div class="form-group">
                    <strong>Current Activity</strong>
                    {!! Form::text('current_activity', $users->details->current_activity, ['class' => 'form-control', 'placeholder' => 'Enter Current Activity', 'id'=>'current_activity']) !!}
                </div>
                <hr>
                <div class="form-group">
                    <strong>Designation</strong>
                    {!! Form::text('designation', $users->details->designation, ['class' => 'form-control', 'placeholder' => 'Enter Designation', 'id'=>'designation']) !!}
                </div>
                <hr>
                <div class="form-group">
                    <strong>Other Experience</strong>
                    {!! Form::text('other_experience', $users->details->other_experience, ['class' => 'form-control', 'placeholder' => 'Other Experience', 'id'=>'other_experience']) !!}
                </div>
                <hr>
                <div class="form-group">
                    {!! Form::submit('Update Professional Details', ['class' => 'btn btn-primary', 'id'=>'updateProfessionalDetails']) !!}
                </div>
            </div>
        </div>
        {!! Form::close() !!}
    </div>
</div>

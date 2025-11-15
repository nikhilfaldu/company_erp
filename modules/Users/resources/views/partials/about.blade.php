<div class="row">
    <div class="col-md-12">
        {!! Form::open(['route' => ['users.updateAbout', $users->id], 'method' => 'PUT', 'id'=>'aboutForm']) !!}
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">About</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <strong>Father Name</strong>
                    {!! Form::text('father_name', $users->details->father_name, ['class' => 'form-control', 'placeholder' => 'Enter Father Name', 'id'=>'father_name']) !!}
                </div>
                <hr>
                <div class="form-group">
                    <strong>Mother Name</strong>
                    {!! Form::text('mother_name', $users->details->mother_name, ['class' => 'form-control', 'placeholder' => 'Enter Mother Name', 'id'=>'mother_name']) !!}
                </div>
                <hr>
                <div class="form-group">
                    <strong>Marital Status</strong>
                    {!! Form::select('marital_status', ['Single' => 'Single', 'Married' => 'Married'], $users->details->marital_status, ['class' => 'form-control', 'id'=>'marital_status']) !!}
                </div>
                <hr>
                <div class="form-group">
                    <strong>Spouse Name</strong>
                    {!! Form::text('spouse_name', $users->details->spouse_name, ['class' => 'form-control', 'placeholder' => 'Enter Spouse Name', 'id'=>'spouse_name']) !!}
                </div>
                <hr>
                <div class="form-group">
                    <strong>Date Of Birth</strong>
                    {!! Form::text('date_of_birth', $users->details->date_of_birth, ['class' => 'form-control datepicker', 'readonly', 'id'=>'date_of_birth']) !!}
                </div>
                <hr>
                <div class="form-group">
                    <strong>Gender</strong>
                    {!! Form::select('gender', ['Male' => 'Male', 'Female' => 'Female', 'Other' => 'Other'], $users->details->gender, ['class' => 'form-control select2', 'id'=>'gender']) !!}
                </div>
                <hr>
                <div class="form-group">
                    {!! Form::submit('Update About', ['class' => 'btn btn-primary', 'id'=>'updateAbout']) !!}
                </div>
            </div>
        </div>
        {!! Form::close() !!}
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        {!! Form::open(['route' => ['users.updateContactDetails', $users->id], 'method' => 'PUT', 'id'=>'contactDetailsForm']) !!}
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Contact Details</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <strong>Permanent Address</strong>
                    {!! Form::text('permanent_address', $users->details->permanent_address, ['class' => 'form-control', 'placeholder' => 'Enter Permanent Address', 'id'=>'permanent_address']) !!}
                </div>
                <hr>
                <div class="form-group">
                    <strong>Address</strong>
                    {!! Form::text('present_address', $users->details->present_address, ['class' => 'form-control', 'placeholder' => 'Enter Address', 'id'=>'present_address']) !!}
                </div>
                <hr>
                <div class="form-group">
                    {!! Form::submit('Update Contact Details', ['class' => 'btn btn-primary', 'id'=>'updateContactDetails']) !!}
                </div>
            </div>
        </div>
        {!! Form::close() !!}
    </div>
</div>
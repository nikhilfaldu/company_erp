<div class="row">
    <div class="col-md-12">
        {!! Form::open(['route' => ['erpSchools.updateContactDetails', $data->id], 'method' => 'PUT', 'id'=>'contactDetailsForm']) !!}
        <div class="card card-primary">
            <div class="card-body">
                <strong>Contact Person</strong>
                {!! Form::text('contact_person', $data->contact->contact_person ?? '', ['class' => 'form-control', 'placeholder' => 'Enter Responsible Person Name']) !!}
                <hr>
                <strong>Mobile Number</strong>
                {!! Form::text('mobile_number', $data->contact->mobile_number ?? '', ['class' => 'form-control', 'placeholder' => 'Enter Mobile Mobile Number']) !!}
                <hr>
                <strong>Alternate Mobile Number</strong>
                {!! Form::text('alternate_mobile_number', $data->contact->alternate_mobile_number ?? '', ['class' => 'form-control', 'placeholder' => 'Enter Alternate Mobile Number']) !!}
                <hr>
                <strong>Email</strong>
                {!! Form::text('email', $data->contact->email ?? '', ['class' => 'form-control', 'placeholder' => 'Enter Email']) !!}
                <hr>
                {!! Form::submit('Update Contact Details', ['class' => 'btn btn-primary', 'id'=>'updateContactDetails']) !!}
            </div>
        </div>
        {!! Form::close() !!}
    </div>
</div>
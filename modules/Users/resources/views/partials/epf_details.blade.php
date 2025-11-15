<div class="row">
    <div class="col-md-12">
        {!! Form::open(['route' => ['users.updateEPFDetails', $users->id], 'method' => 'PUT', 'id'=>'epfDetailsForm']) !!}
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">EPF Details</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <strong>EPF Number</strong>
                    {!! Form::text('epf_number', $users->details->epf_number, ['class' => 'form-control', 'placeholder' => 'Enter EPF Number', 'id'=>'epf_number']) !!}
                </div>
                <hr>
                <div class="form-group">
                    <strong>EPF Join Date</strong>
                    {!! Form::text('epf_join_date', $users->details->epf_join_date, ['class' => 'form-control datepicker', 'readonly', 'id'=>'epf_join_date']) !!}
                </div>
                <hr>
                <div class="form-group">
                    <strong>Nominee Name</strong>
                    {!! Form::text('nominee_name', $users->details->nominee_name, ['class' => 'form-control', 'placeholder' => 'Enter Nominee Name', 'id'=>'nominee_name']) !!}
                </div>
                <hr>
                <div class="form-group">
                    <strong>Nominee Relation</strong>
                    {!! Form::text('nominee_relation', $users->details->nominee_relation, ['class' => 'form-control', 'placeholder' => 'Enter Nominee Relation', 'id'=>'nominee_relation']) !!}
                </div>
                <hr>
                <div class="form-group">
                    <strong>Nominee Date Of Birth</strong>
                    {!! Form::text('nominee_dob', $users->details->nominee_dob, ['class' => 'form-control datepicker', 'readonly', 'id'=>'nominee_dob']) !!}
                </div>
                <hr>
                <div class="form-group">
                    {!! Form::submit('Update EPF Details', ['class' => 'btn btn-primary', 'id'=>'updateEPFDetails']) !!}
                </div>
            </div>
        </div>
        {!! Form::close() !!}
    </div>
</div>
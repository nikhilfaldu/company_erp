<div class="row">
    <div class="col-md-12">
        {!! Form::open(['route' => ['users.updateSalaryDetails', $users->id], 'method' => 'PUT', 'id'=>'salaryDetailsForm']) !!}
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Salary Details</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <strong>Name As per Bank Account</strong>
                    {!! Form::text('name_as_per_bank_account', $users->details->name_as_per_bank_account, ['class' => 'form-control', 'placeholder' => 'Enter Name As Per Bank', 'id'=>'name_as_per_bank_account']) !!}
                </div>
                <hr>
                <div class="form-group">
                    <strong>Bank</strong>
                    {!! Form::text('bank', $users->details->bank, ['class' => 'form-control', 'placeholder' => 'Enter Bank Name']) !!}
                </div>
                <hr>
                <div class="form-group">
                    <strong>Bank Branch</strong>
                    {!! Form::text('bank_branch', $users->details->bank_branch, ['class' => 'form-control', 'placeholder' => 'Enter Bank Branch','id'=>'bank_branch']) !!}
                </div>
                <hr>
                <div class="form-group">
                    <strong>IFSC Code</strong>
                    {!! Form::text('ifsc_code', $users->details->ifsc_code, ['class' => 'form-control', 'placeholder' => 'Enter IFSC Code','id'=>'ifsc_code']) !!}
                </div>  
                <hr>
                <div class="form-group">
                    <strong>Bank Account Number</strong>
                    {!! Form::text('bank_ac_number', $users->details->bank_ac_number, ['class' => 'form-control', 'placeholder' => 'Enter Bank Account Number', 'id'=>'bank_ac_number']) !!}
                </div>
                <hr>
                <div class="form-group">
                    <strong>Salary</strong>
                    {!! Form::number('salary', $users->getLatestSalary->salary, ['class' => 'form-control', 'placeholder' => 'Enter Salary', 'readonly', 'id'=>'salary']) !!}
                </div>
                <hr>
                <div class="form-group">
                    {!! Form::submit('Update Salary Details', ['class' => 'btn btn-primary', 'id'=>'updateSalaryDetails']) !!}
                </div>
            </div>
        </div>
        {!! Form::close() !!}
    </div>
</div>
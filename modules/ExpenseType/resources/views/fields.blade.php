<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('expense_type', 'Expense Type *', ['class' => 'form-label']) !!}
            {!! Form::text('expense_type', null, ['class' => 'form-control', 'placeholder' => 'Enter Expense Type']) !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('remarks', 'Remarks *', ['class' => 'form-label']) !!}
            {!! Form::text('remarks', null, [
                'id' => 'remarks',
                'placeholder' => 'Enter Remarks',
                'class' => 'form-control',
            ]) !!}
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <p><b>Note : </b> Do Not create Fees, Wallet, Salary Etc. That will automate by system.</p>
            {!! Form::submit('Submit', ['id' => 'saveexpenseType', 'class' => 'btn btn-primary']) !!}
            <button data-dismiss="modal" class="btn btn-secondary ml-2">Cancel </button>
        </div>
    </div>
</div>

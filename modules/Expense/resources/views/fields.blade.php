<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Expense type *</label>
            <select id="expense_type" class="form-control select2 select2field" name="expense_type_id">
                <option value="">Select Expense type</option>
                @foreach ($expenseTypes as $value)
                    @if (isset($data) && $data->expense_type_id == $value->id)
                        <option selected value="{{ $value->id }}">{{ $value->expense_type }}</option>
                    @else
                        <option value="{{ $value->id }}">{{ $value->expense_type }}</option>
                    @endif
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Expense Supplier *</label>
            <select id="supplier_id" class="form-control select2 select2field" name="supplier_id">
                <option value="">Select Expense Supplier</option>
                @foreach ($expenseSupplier as $value)
                    @if (isset($data) && $data->supplier_id == $value->id)
                        <option selected value="{{ $value->id }}">{{ $value->supplier_name }}</option>
                    @else
                        <option value="{{ $value->id }}">{{ $value->supplier_name }}</option>
                    @endif
                @endforeach
            </select>
        </div>
    </div>
    @if (Auth::user()->getIsSuperAdmin())
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('payment_date', 'Payment Date *', ['class' => 'form-label']) !!}
            {!! Form::text('payment_date', null, [
                'id' => 'payment_date',
                'placeholder' => 'Enter Payment Date',
                'class' => 'form-control datepicker',
                'readonly',
            ]) !!}
        </div>
    </div>
    @else
    {!! Form::hidden('payment_date', date('Y-m-d')) !!}
    @endif
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('description', 'Description *', ['class' => 'form-label']) !!}
            {!! Form::text('description', null, [
                'id' => 'description',
                'placeholder' => 'Enter Description',
                'class' => 'form-control',
            ]) !!}
        </div>
    </div>
    @if (isset($data) && $data->debit_amount == 0)
        <div class="col-md-6" id="credit-field">
            <div class="form-group">
                {!! Form::label('credit_amount', 'Credit Amount *', ['class' => 'form-label']) !!}
                {!! Form::number('credit_amount', null, ['class' => 'form-control', 'placeholder' => 'Enter Credit Amount']) !!}
            </div>
        </div>
    @elseif(isset($data) && $data->credit_amount == 0)
        <div class="col-md-6" id="debit-field">
            <div class="form-group">
                {!! Form::label('debit_amount', 'Debit Amount *', ['class' => 'form-label']) !!}
                {!! Form::number('debit_amount', null, ['class' => 'form-control', 'placeholder' => 'Enter Debit Amount']) !!}
            </div>
        </div>
    @else
        <div class="col-md-6" id="credit-field">
            <div class="form-group">
                {!! Form::label('credit_amount', 'Credit Amount *', ['class' => 'form-label']) !!}
                {!! Form::number('credit_amount', null, ['class' => 'form-control', 'placeholder' => 'Enter Credit Amount']) !!}
            </div>
        </div>
        <div class="col-md-6" id="debit-field">
            <div class="form-group">
                {!! Form::label('debit_amount', 'Debit Amount *', ['class' => 'form-label']) !!}
                {!! Form::number('debit_amount', null, ['class' => 'form-control', 'placeholder' => 'Enter Debit Amount']) !!}
            </div>
        </div>
    @endif
    <div class="col-md-6">
        <div class="form-group">
            <label>Payment Mode *</label>
            <select id="payment_mode" class="form-control select2 select2field" name="payment_mode"
               >
                <option value="{{ config('constants.PAYMENT_MODE.CASH') }}">{{ config('constants.PAYMENT_MODE.CASH') }}
                </option>
                <option value="{{ config('constants.PAYMENT_MODE.ONLINE') }}">
                    {{ config('constants.PAYMENT_MODE.ONLINE') }}</option>
                <option value="{{ config('constants.PAYMENT_MODE.CHEQUE') }}">
                    {{ config('constants.PAYMENT_MODE.CHEQUE') }}</option>
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('invoice_no', 'Invoice No', ['class' => 'form-label']) !!}
            {!! Form::text('invoice_no', null, [
                'id' => 'invoice_no',
                'placeholder' => 'Enter Invoice No',
                'class' => 'form-control',
            ]) !!}
        </div>
    </div>
    <div class="col-md-6 check-field">
        <div class="form-group">
            {!! Form::label('cheque_no', 'Cheque No', ['class' => 'form-label']) !!}
            {!! Form::text('cheque_no', null, [
                'id' => 'cheque_no',
                'placeholder' => 'Enter Cheque No',
                'class' => 'form-control',
            ]) !!}
        </div>
    </div>
    <div class="col-md-6 reference-field">
        <div class="form-group">
            {!! Form::label('reference_no', 'Reference No', ['class' => 'form-label']) !!}
            {!! Form::text('reference_no', null, [
                'id' => 'reference_no',
                'placeholder' => 'Enter Reference No',
                'class' => 'form-control',
            ]) !!}
        </div>
    </div>
    @if(!isset($data))
    <div class="col-md-12">
        <div class="dropzone" id="my-dropzone"></div>
    </div>
    @endif
    <div class="col-md-12">
        <div class="form-group">
            {!! Form::submit('Submit', ['id' => 'saveexpense', 'class' => 'btn btn-primary']) !!}
            <button data-dismiss="modal" class="btn btn-secondary ml-2">Cancel </button>
        </div>
    </div>
</div>

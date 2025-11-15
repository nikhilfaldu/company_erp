<div class="row" >

    {!! Form::hidden('school_id', $school_id ?? $invoice->school_id) !!}
        
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('invoice_date', 'Invoice Date', ['class' => 'form-label']) !!}
            {!! Form::date('invoice_date', null, ['class' => 'form-control datepicker', 'readonly']) !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('state', 'State', ['class' => 'form-label']) !!}
            {!! Form::text('state', null, ['class' => 'form-control', 'placeholder' => 'Enter State']) !!}
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('gst_no', 'GST No', ['class' => 'form-label']) !!}
            {!! Form::text('gst_no', null, ['class' => 'form-control', 'placeholder' => 'Enter GST Number']) !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('pan_no', 'PAN No', ['class' => 'form-label']) !!}
            {!! Form::text('pan_no', null, ['class' => 'form-control', 'placeholder' => 'Enter PAN Number']) !!}
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('student_qty', 'No. of Students', ['class' => 'form-label']) !!}
            {!! Form::number('student_qty', null, ['class' => 'form-control', 'placeholder' => 'Enter Student Quantity']) !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('rate', 'Rate (Without GST)', ['class' => 'form-label']) !!}
            {!! Form::number('rate', null, ['class' => 'form-control', 'step' => '0.01', 'placeholder' => 'Enter Rate']) !!}
        </div>
    </div>

    <div class="col-md-12">
        <div class="form-group">
            {!! Form::label('discount', 'Discount', ['class' => 'form-label']) !!}
            {!! Form::number('discount', null, ['class' => 'form-control', 'step' => '0.01', 'placeholder' => 'Enter Discount']) !!}
        </div>
    </div>

    {!! Form::submit('Submit', ['id' => 'saveinvoice', 'class' => 'btn btn-primary']) !!}
    <button data-dismiss="modal" class="btn btn-secondary ml-2">Cancel</button>
</div>
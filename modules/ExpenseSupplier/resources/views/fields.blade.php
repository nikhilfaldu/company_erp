<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('supplier_name', 'Supplier Name *', ['class' => 'form-label']) !!}
            {!! Form::text('supplier_name', null, ['class' => 'form-control', 'placeholder' => 'Enter Supplier Name']) !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('contact_no_1', 'Contact No 1 *', ['class' => 'form-label']) !!}
            {!! Form::number('contact_no_1', null, ['class' => 'form-control', 'placeholder' => 'Enter Contact No 1']) !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('contact_no_2', 'Contact No 2', ['class' => 'form-label']) !!}
            {!! Form::number('contact_no_2', null, ['class' => 'form-control', 'placeholder' => 'Enter Contact No 2']) !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('email', 'Email Address', ['class' => 'form-label']) !!}
            {!! Form::text('email', null, ['class' => 'form-control', 'placeholder' => 'Enter Email Address']) !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('address', 'Address', ['class' => 'form-label']) !!}
            {!! Form::text('address', null, ['class' => 'form-control', 'placeholder' => 'Enter Address']) !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('remarks', 'Remarks', ['class' => 'form-label']) !!}
            {!! Form::text('remarks', null, [
                'id' => 'remarks',
                'placeholder' => 'Enter Remarks',
                'class' => 'form-control',
            ]) !!}
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            {!! Form::label('supply_items', 'Supply Items', ['class' => 'form-label']) !!}
            {!! Form::text('supply_items', null, [
                'class' => 'form-control',
                'placeholder' => 'Enter Supply Items',
            ]) !!}
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            {!! Form::submit('Submit', ['id' => 'saveexpenseSupplier', 'class' => 'btn btn-primary']) !!}
            <button data-dismiss="modal" class="btn btn-secondary ml-2">Cancel </button>
        </div>
    </div>
</div>

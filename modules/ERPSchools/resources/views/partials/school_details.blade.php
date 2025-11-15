<div class="row">
    <div class="col-md-12">
        {!! Form::open(['route' => ['erpSchools.updateSchoolDetails', $data->id], 'method' => 'PUT', 'id'=>'schoolDetailsForm', 'files' => true]) !!}
        <div class="card card-primary">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group text-center">
                            <label><strong>Transparent School Logo (Only jpg, jpeg, png Allowed) *</strong></label>
                            <div class="imageWrapper">
                                @if (isset($data->logo))
                                    <img class="image-product-logo" style="height:200px;width:200px"
                                        src="{{ asset($data->logo) }}">
                                @else
                                    <img class="image-product-logo" style="height:200px;width:200px"
                                        src="http://dummyimage.com/400x200/f5f5f5/000000&text=Please+School+logo">
                                @endif
                                <button class="file-upload {{ $errors->has('logo') ? 'is-invalid' : '' }}">
                                    <input type="file" name="logo" class="file-input form-control">Choose Logo
                                </button>
                                {!! $errors->first('logo', '<span class="error invalid-feedback">:message</span>') !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">

                        <strong>School Name</strong>
                        {!! Form::text('school_name', $data->school_name, ['class' => 'form-control', 'placeholder' => 'Enter School Name']) !!}
                        <hr>
                        <strong>Address</strong>
                        {!! Form::text('address', $data->address, ['class' => 'form-control', 'placeholder' => 'Enter Address']) !!}
                        <hr>
                        {!! Form::submit('Update School Details', ['class' => 'btn btn-primary', 'id' =>'updateSchoolDetails']) !!}
                    </div>

                </div>
            </div>
        </div>
        {!! Form::close() !!}
    </div>
</div>

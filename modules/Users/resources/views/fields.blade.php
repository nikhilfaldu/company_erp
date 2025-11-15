<div id="personal-part" class="content" role="tabpanel" aria-labelledby="personal-part-trigger">
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                {!! Form::label('first_name', 'First Name *', ['class' => 'form-label']) !!}
                {!! Form::text('first_name', null, ['class' => 'form-control', 'placeholder' => 'Enter First Name']) !!}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                {!! Form::label('last_name', 'Last Name *', ['class' => 'form-label']) !!}
                {!! Form::text('last_name', null, ['class' => 'form-control', 'placeholder' => 'Enter Last Name']) !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {!! Form::label('mobile_number', 'Mobile Number *', ['class' => 'form-label']) !!}
                {!! Form::tel('mobile_number', null, [
                    'class' => 'form-control ' . ($errors->has('mobile_number') ? 'is-invalid' : ''),
                    'placeholder' => 'Enter Mobile Number',
                ]) !!}
                {!! $errors->first('mobile_number', '<span class="error invalid-feedback">:message</span>') !!}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                {!! Form::label('alternate_mobile_number', 'Alternate Mobile Number', ['class' => 'form-label']) !!}
                {!! Form::tel('alternate_mobile_number', null, [
                    'class' => 'form-control ' . ($errors->has('alternate_mobile_number') ? 'is-invalid' : ''),
                    'placeholder' => 'Enter Alternate Mobile Number',
                ]) !!}
                {!! $errors->first('alternate_mobile_number', '<span class="error invalid-feedback">:message</span>') !!}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                {!! Form::label('email', 'Email *', ['class' => 'form-label']) !!}
                {!! Form::email('email', null, [
                    'class' => 'form-control ' . ($errors->has('email') ? 'is-invalid' : ''),
                    'placeholder' => 'Enter Email',
                ]) !!}
                {!! $errors->first('email', '<span class="error invalid-feedback">:message</span>') !!}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group {{ $errors->has('department') ? 'is-invalid' : '' }}">
                <label>Department</label>
                <select id="issue_select" class="form-control select2" name="department_id">
                    @foreach ($department as $value)
                        @if (isset($data) && $department->where('head', $data->id)->first())
                            @if (isset($data) && $data->department == $value->id)
                                <option value="{{ $value->id }}" selected>{{ $value->name }}</option>
                            @else
                                <option value="{{ $value->id }}" disabled>{{ $value->name }}</option>
                            @endif
                        @else
                            @if (isset($data) && $data->department == $value->id)
                                <option value="{{ $value->id }}" selected>{{ $value->name }}</option>
                            @else
                                <option value="{{ $value->id }}">{{ $value->name }}</option>
                            @endif
                        @endif
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group {{ $errors->has('roles') ? 'is-invalid' : '' }}">
                <label>Role *</label>
                @if (isset($userRole))
                    {!! Form::select('roles', $roles, $userRole, ['class' => 'form-control select2']) !!}
                @else
                    {!! Form::select('roles', $roles, [], ['class' => 'form-control select2']) !!}
                @endif
                {!! $errors->first('roles', '<span class="error invalid-feedback">:message</span>') !!}
            </div>
        </div>
        {!! Form::submit('Submit', ['id' => 'saveusers', 'class' => 'btn btn-primary']) !!}
        <button data-dismiss="modal" class="btn btn-secondary ml-2">Cancel</button>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>User Name *</label>
            <select id="user_select" class="form-control select2" name="user_id">
                @foreach ($users as $user)
                @if(isset($userSelect))
                <option disabled @if($userSelect==$user->id ) selected @endif value="{{ $user->id }}">{{ $user->name }}</option>
                @else
                <option value="{{ $user->id }}">{{ $user->first_name }} {{ $user->last_name }}</option>
                @endif
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
        <label for="for_year" class="form-label">For Year *</label>
            <select class="form-control select2" id="for_year" name="for_year">
                @for ($year = date('Y'); $year > date('Y') - 5; $year--)
                @if(isset($yearSelect))
                <option disabled @if($yearSelect == $year ) selected @endif value="{{$year}}">{{$year}}</option>
                @else
                <option value="{{$year}}">
                    {{$year}}
                </option>
                @endif
                @endfor
            </select>
        </div>
    </div>
    @foreach ($leaveTypes as $leaveType)
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label($leaveType->leave_name, strtoupper($leaveType->leave_name) . ' *',['class' => 'form-label']) !!}
            {!! Form::text($leaveType->leave_name, null, [
                'class' => 'form-control '.($errors->has($leaveType->leave_name) ? 'is-invalid':''),
                'placeholder' => 'Enter '.$leaveType->leave_name,
                'required' => true
            ]) !!}
            {!! $errors->first($leaveType->leave_name, '<span class="error invalid-feedback">:message</span>') !!}
        </div>
    </div>
    @endforeach
    <div class="col-md-12">
    {!! Form::submit('Submit', ['id'=>'savedepartment','class' => 'btn btn-primary']) !!}
    <button data-dismiss="modal" class="btn btn-secondary ml-2">Cancel </button>
    </div>
</div>
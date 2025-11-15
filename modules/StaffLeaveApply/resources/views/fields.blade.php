<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('start_date', 'Start Date *',['class' => 'form-label']) !!}
            {!! Form::text('start_date', null, ['id' => 'add_start_date','placeholder'=>'Enter Start Date','class' => 'form-control start_date'.($errors->has('start_date') ? 'is-invalid':''),'readonly']) !!}
            {!! $errors->first('start_date','<span class="error invalid-feedback">:message</span>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('end_date', 'End Date *',['class' => 'form-label']) !!}
            {!! Form::text('end_date', null, ['disabled','id' => 'add_end_date','placeholder'=>'Enter End Date','class' => 'form-control '.($errors->has('end_date') ? 'is-invalid':''),'readonly']) !!}
            {!! $errors->first('end_date','<span class="error invalid-feedback">:message</span>') !!}
        </div>
    </div>
    <div class=" col-sm-12 col-lg-12 mt-lg-12 mt-2 mt-2 ml-4 d-flex align-items-center ">
        <div class="form-group">
            <input name="half_leave" disabled="true" value="true" id="half_leave" type="checkbox" class="custom-control-input custom-control-input-danger custom-control-input-outline">
            <label for="half_leave" class="custom-control-label">&nbsp;Half Leave</label>
            <span style="color: black;" data-toggle="tooltip" data-placement="right" title="Half leave is not allowed with multiple dates" style="margin: 28px 0px;" aria-describedby="ui-id-2"><i class="fa fa-info-circle"></i></span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Leave Type *</label>
            <select id="issue_select" class="form-control select2" name="leave_type">
                @foreach ($leavetype as $value)
                    @php
                        $leaveBalance = $leavebalance->where('leave_type_id', $value->id)->first();
                    @endphp
                    
                    @if (!$leaveBalance || is_null($leaveBalance->balance) || $leaveBalance->balance > 0)
                        <option value="{{ $value->id }}">
                            {{ $value->leave_name }} 
                            @if ($leaveBalance && !is_null($leaveBalance->balance)) 
                                ({{ $leaveBalance->balance }}) 
                            @endif
                        </option>
                    @endif
                @endforeach
            </select>
        </div>
    </div>
    @if(Request::get('leaveuid') == "yes")
    <div class="col-md-6">
        <div class="form-group">
            <label><b>Select User</b></label>
            <select class="select2" id="created_by" name="created_by">
                <option value="">
                    Select User
                </option>
                @foreach($users as $user)
                <option value="{{$user->id}}">
                    {{$user->first_name}} {{$user->last_name}}
                </option>
                @endforeach
            </select>
        </div>
    </div>
    @else
    {!! Form::hidden('created_by', Auth::id() , ['id' => 'created_by']) !!}
    @endif
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('reason', 'Leave Reason *',['class' => 'form-label']) !!}
            {!! Form::text('reason', null, ['class' => 'form-control '.($errors->has('reason') ? 'is-invalid':''),'placeholder'=>'Enter Leave Reason']) !!}
            {!! $errors->first('reason','<span class="error invalid-feedback">:message</span>') !!}
        </div>
    </div>
    <div class="col-md-12">
        {!! Form::submit('Submit', ['id'=>'saveleave','class' => 'btn btn-primary']) !!}
        <a href="{{ url()->previous() }}" class="btn btn-secondary ml-2" >Cancel</a>
    </div>
</div>
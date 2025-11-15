<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            {!! Form::label('name', 'Department Name *', ['class' => 'form-label']) !!}
            {!! Form::text('name', null, [
                'class' => 'form-control ' . ($errors->has('name') ? 'is-invalid' : ''),
                'placeholder' => 'Enter Department Name',
            ]) !!}
        </div>
    </div>
    <div class=" col-sm-12 col-lg-12 mt-lg-12 mt-2 mt-2 ml-4 d-flex align-items-center ">
        <div class="form-group">
            <input name="educational" @if (isset($data->educational) && $data->educational == 1) checked @endif value="true" id="educational"
                type="checkbox" class="custom-control-input custom-control-input-danger custom-control-input-outline">
            <label for="educational" class="custom-control-label">&nbsp; Educational</label>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label>Head Of The Department *
            </label>
            {!! Form::select(
                'head',
                $users->mapWithKeys(fn($u) => [$u->id => $u->first_name . ' ' . $u->last_name]),
                $userSelect ?? null,
                [
                    'class' => 'form-control select2',
                    'id' => 'issue_select',
                    'placeholder' => 'Select Head of Department',
                ],
            ) !!}
        </div>
    </div>
    {!! Form::submit('Submit', ['id' => 'savedepartment', 'class' => 'btn btn-primary']) !!}
    <button data-dismiss="modal" class="btn btn-secondary ml-2">Cancel </button>
</div>

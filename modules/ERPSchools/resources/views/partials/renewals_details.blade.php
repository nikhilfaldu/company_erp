<div class="card renewals-date">
    <div class="card-body">
        <div class="generate-buttons">
            @can('create leave balance')
                <a id="addRenewals" data-toggle="modal" data-target="#newRenewals" href="#" class="btn btn-primary">
                    <i class="fa fa-plus-square"></i> Add Renewals Date</a>
            @endcan
        </div>
        <table id="leavebalance_table" class="table display table-striped table-borderless dt-responsive">
            <thead>
                <tr>
                    <th>Action</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data->renewals as $renewals)
                    <tr>
                        <td> <button type="button" class="btn deleteERPRenewsEntry" title="Delete" data-deleteERPRenewalsid="{{ $renewals->id }}"><i class="fa fa-trash"></i></button> </td>
                        <td>{{ $renewals->start_date }}</td>
                        <td>{{ $renewals->end_date }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="modal" id="newRenewals" role="dialog" aria-labelledby="roleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modeltitle" class="box-title popup-title m-0">Add Renewals Date</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                {!! Form::open(['id' => 'createeRenewals_form', 'url' => route('erpSchools.storeRenewalsDate', $data->id), 'method' => 'POST']) !!}
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('start_date', 'Start Date *', ['class' => 'form-label']) !!}
                            {!! Form::text('start_date', null, ['class' => 'form-control datepicker', 'placeholder' => 'Enter Start Date', 'readonly']) !!}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('end_date', 'End Date *', ['class' => 'form-label']) !!}
                            {!! Form::text('end_date', null, ['class' => 'form-control datepicker', 'placeholder' => 'Enter End Date', 'readonly']) !!}
                        </div>
                    </div>
                    {!! Form::submit('Submit', ['id' => 'saveRenewals', 'class' => 'btn btn-primary']) !!}
                    <button data-dismiss="modal" class="btn btn-secondary ml-2">Cancel </button>
                </div>
                {!! Form::close() !!}
            </div>
        </div>
    </div>
</div>

{!! JsValidator::formRequest('ERPSchools\Http\Requests\CreateERPSchoolsRenewalsRequest', '#createeRenewals_form') !!}

<script>   
    var renewalsRoute = {
        storeRenewals: "{{ route('erpSchools.storeRenewalsDate', $data->id) }}",
        deleteRenewals: "{{ route('erpSchools.deleteRenewalsDate', ':did') }}",
    }
</script>

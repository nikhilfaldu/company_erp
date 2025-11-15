<div class="row">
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
            {!! Form::label('company_name', 'Company Name', ['class' => 'form-label']) !!}
            {!! Form::text('company_name', null, ['class' => 'form-control', 'placeholder' => 'Enter Company Name']) !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {!! Form::label('company_address', 'Company Address', ['class' => 'form-label']) !!}
            {!! Form::text('company_address', null, ['class' => 'form-control', 'placeholder' => 'Enter Company Address']) !!}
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

    <div class="card-body">
        <div class="form-group">
            <label class="form-label">Invoice Amount Details</label>
            <table class="table table-bordered text-center w-100" id="invoice_items_table">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>Rate Type</th>
                        <th>Rate</th>
                        <th>Discount</th>
                        <th>HSN/SAC Description</th>
                        <th>Quntity</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="invoice_items_body">
                    @if (isset($invoice) && $invoice->invoiceDetails && count($invoice->invoiceDetails))
                        @foreach ($invoice->invoiceDetails as $item)
                            <tr class="existing-row" id="row_{{ $item->id }}">
                                <td>
                                    {!! Form::select(
                                        'rate_type[]',
                                        [
                                            '' => 'Select',
                                            'with_gst' => 'With GST',
                                            'without_gst' => 'Without GST',
                                        ],
                                        $item->rate_with_gst ? 'with_gst' : 'without_gst',
                                        ['class' => 'form-control rate_type_select w-100 px-2'],
                                    ) !!}
                                    {!! Form::hidden('amount_ids[]', $item->id) !!}
                                </td>
                                <td>
                                    {!! Form::number('rate_without_gst[]', $item->rate_without_gst, [
                                        'class' => 'form-control rate_input rate_without_gst ' . ($item->rate_without_gst ? '' : 'd-none'),
                                        'step' => '0.01',
                                        'placeholder' => 'Rate (Without GST)',
                                    ]) !!}
                                    {!! Form::number('rate_with_gst[]', $item->rate_with_gst, [
                                        'class' => 'form-control mt-1 rate_input rate_with_gst ' . ($item->rate_with_gst ? '' : 'd-none'),
                                        'step' => '0.01',
                                        'placeholder' => 'Rate (With GST)',
                                    ]) !!}
                                </td>
                                <td>
                                    {!! Form::number('discount[]', $item->discount, [
                                        'class' => 'form-control w-100 px-2',
                                        'step' => '0.01',
                                        'placeholder' => 'Enter Discount',
                                    ]) !!}
                                </td>
                                @php
                                    $selectedHSN =
                                        $item->hsn_sac_code && $item->hsn_sac_description
                                            ? $item->hsn_sac_code . ' - ' . $item->hsn_sac_description
                                            : old("hsn_sac_description.$key");
                                @endphp

                                <td>
                                    {!! Form::select('hsn_sac_description[]', $hsnOptions, $selectedHSN, ['class' => 'form-control w-100 px-2']) !!}
                                </td>

                                <td>
                                    {!! Form::number('quantity[]', $item->quantity, [
                                        'class' => 'form-control w-100 px-2',
                                        'placeholder' => 'Qty',
                                    ]) !!}
                                </td>
                                <td>
                                    <button type="button" class="deleteInvoiceAmountEntry btn btn-danger remove-row"
                                        data-deleteeventid="{{ $item->id }}">
                                        <i class="fa fa-trash text-white"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    @endif

                    <tr>
                        <td>
                            <select name="rate_type[]" class="form-control rate_type_select">
                                <option value="" selected disabled>Select</option>
                                <option value="with_gst">With GST</option>
                                <option value="without_gst">Without GST</option>
                            </select>
                        </td>
                        <td>
                            <input type="number" name="rate_without_gst[]"
                                class="form-control rate_input rate_without_gst d-none" step="0.01"
                                placeholder="Rate (Without GST)" />
                            <input type="number" name="rate_with_gst[]"
                                class="form-control rate_input rate_with_gst d-none" step="0.01"
                                placeholder="Rate (With GST)" />
                        </td>
                        <td>
                            <input type="number" name="discount[]" class="form-control" step="0.01"
                                placeholder="Enter Discount" />
                        </td>
                        <td>
                            {!! Form::select('hsn_sac_description[]', ['' => 'Select HSN/SAC'] + $hsnOptions, null, ['class' => 'form-control w-100 px-2']) !!}
                        </td>
                        <td>
                            <input type="number" name="quantity[]" class="form-control" placeholder="Qty" />
                        </td>
                        <td>
                            <button type="button" class="btn btn-dark add-row"><i
                                    class="fa fa-plus text-white"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
{!! Form::submit('Submit', ['id' => 'saveinvoice', 'class' => 'btn btn-primary']) !!}
<button data-dismiss="modal" class="btn btn-secondary ml-2">Cancel</button>

<script>
    var companyInvoiceAmountRoute = {
        delete: "{{ route('company-invoice.deleteInvoiceAmountDetail', ':did') }}",
    };
</script>

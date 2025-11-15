<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::model($invoice, ['route' => ['invoice.update', $invoice->id], 'method' => 'PATCH', 'id' => 'editinvoice_form']) !!}
                        {{-- {!! Form::hidden('school_id', $school_id ?? $invoice->school_id) !!} --}}
                        @include('ERPSchools::Invoice.fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
</section>

{!! JsValidator::formRequest('ERPSchools\Http\Requests\CreateInvoiceRequest', '#editinvoice_form') !!}

<script>
    var invoiceRoute = {
        update: "{{ route('invoice.update', $invoice->id) }}",
    };
</script>

<script src="{{ asset(mix('js/page-level-js/erpSchools/invoice/edit.js')) }}"></script>
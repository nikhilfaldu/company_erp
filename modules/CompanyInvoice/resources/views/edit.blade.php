<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::model($invoice, [
                        'route' => ['company-invoice.update', $invoice->id],
                        'method' => 'PATCH',
                        'id' => 'editinvoice_form',
                    ]) !!}
                    @include('CompanyInvoice::fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
</section>

{!! JsValidator::formRequest('CompanyInvoice\Http\Requests\CreateInvoiceRequest', '#editinvoice_form') !!}

<script>
    var companyInvoiceRoute = {
        update: "{{ route('company-invoice.update', $invoice->id) }}",
        store: "{{ route('company-invoice.store') }}",
    };
    window.hsnOptions = @json($hsnOptions);
</script>

<script src="{{ asset(mix('js/page-level-js/CompanyInvoice/edit.js')) }}"></script>

<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::open(['route' => 'company-invoice.store', 'id' => 'createinvoice_form']) !!}
                    @include('CompanyInvoice::fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
</section>

{!! JsValidator::formRequest('CompanyInvoice\Http\Requests\CreateInvoiceRequest', '#createinvoice_form') !!}

<script>
    var companyInvoiceRoute = {
        store: "{{ route('company-invoice.store') }}",
        create: "{{ route('company-invoice.create') }}",
    };
    window.hsnOptions = @json($hsnOptions);
</script>

<script src="{{ asset(mix('js/page-level-js/CompanyInvoice/create.js')) }}"></script>

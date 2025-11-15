<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::open(['route' => 'invoice.store', 'id' => 'createinvoice_form']) !!}
                        <!-- Hidden input for school_id -->
                        {{-- {!! Form::hidden('school_id', $school_id ?? null) !!} --}}
                        @include('ERPSchools::Invoice.fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
</section>

{!! JsValidator::formRequest('ERPSchools\Http\Requests\CreateInvoiceRequest', '#createinvoice_form') !!}

<script>
    var invoiceRoute = {
        store: "{{ route('invoice.store') }}",
        create: "{{ route('invoice.create') }}", 
    };

    var schoolId = "{{ $school_id }}";
</script>

<script src="{{ asset(mix('js/page-level-js/erpSchools/invoice/create.js')) }}"></script>

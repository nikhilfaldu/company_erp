<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::open(['route' => 'ranndass-enquiry.store', 'method' => 'POST', 'id' => 'createRanndassEnquiryForm']) !!}
                    @include('RanndassEnquiry::fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
</section>
{!! JsValidator::formRequest('RanndassEnquiry\Http\Requests\CreateRanndassEnquiryRequest', '#createRanndassEnquiryForm') !!}
<script>
    var ranndassEnquiryStoreRoute = "{{ route('ranndass-enquiry.store') }}";
</script>
<script src="{{ asset(mix('js/page-level-js/ranndassEnquiry/create.js')) }}"></script>
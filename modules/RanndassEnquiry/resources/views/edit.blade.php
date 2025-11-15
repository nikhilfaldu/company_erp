<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::model($data, ['route' => ['ranndass-enquiry.update', $data->id], 'method' => 'PUT', 'id' => 'updateRanndassEnquiryForm']) !!}
                    @include('RanndassEnquiry::fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
</section>
{!! JsValidator::formRequest('RanndassEnquiry\Http\Requests\CreateRanndassEnquiryRequest', '#updateRanndassEnquiryForm') !!}
<script>
    var ranndassEnquiryUpdateRoute = "{{ route('ranndass-enquiry.update', $data->id) }}"; 
</script>
<script src="{{ asset(mix('js/page-level-js/ranndassEnquiry/edit.js')) }}"></script>
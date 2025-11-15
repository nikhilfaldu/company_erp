<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-default">
                    <div class="card-body">
                        {!! Form::open(['route' => 'enquiry.store','id'=>'createenquiry_form']) !!}
                        @include('Enquiry::fields')
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
    </div>
    </div>
</section>
{!! JsValidator::formRequest('Enquiry\Http\Requests\CreateEnquiryRequest', '#createenquiry_form') !!}
<script>
     var enquiryCreateRoute = {
        store: "{{ route('enquiry.store') }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/Enquiry/create.js')) }}"></script>
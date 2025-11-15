<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-default">
                    <div class="card-body">
                        {!! Form::model($data, ['route' => ['enquiry.update', $data->id],'id'=>'editenquiry_form']) !!}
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
{!! JsValidator::formRequest('Enquiry\Http\Requests\CreateEnquiryRequest', '#editenquiry_form') !!}
<script>
     var enquiryEditRoute = {
        update: "{{ route('enquiry.update', $data->id) }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/Enquiry/edit.js')) }}"></script>

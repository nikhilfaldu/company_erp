<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-default">
                    <div class="card-body">
                        {!! Form::model($data, ['route' => ['career.update', $data->id], 'method' => 'PATCH', 'id' => 'createcareer_form', 'enctype' => 'multipart/form-data']) !!}
                        @include('Career::fields', ['job_titles' => $job_titles])
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
{!! JsValidator::formRequest('Career\Http\Requests\CreateCareerRequest', '#editcareer_form') !!}
<script>
     var careerCreateRoute = {
        store: "{{ route('career.update', $data->id) }}",  
    };
</script>
<script src="{{ asset(mix('js/page-level-js/Career/create.js')) }}"></script>
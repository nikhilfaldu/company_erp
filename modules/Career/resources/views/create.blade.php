<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-default">
                    <div class="card-body">
                        {!! Form::open(['route' => 'career.store','id'=>'createcareer_form']) !!}
                        @include('Career::fields', ['job_titles' => $job_titles])
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
    </div>
</section>
{!! JsValidator::formRequest('Career\Http\Requests\CreateCareerRequest', '#createcareer_form') !!}
<script>
     var careerCreateRoute = {
        store: "{{ route('career.store') }}",  
    };
</script>
<script src="{{ asset(mix('js/page-level-js/Career/create.js')) }}"></script>
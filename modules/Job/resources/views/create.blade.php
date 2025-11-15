<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::open(['route' => 'job.store', 'enctype' => 'multipart/form-data' ,'id'=>'createjobs_form']) !!}
                    @include('Job::fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
        <!-- /.card -->
    </div>
    </div>
</section>
{!! JsValidator::formRequest('Job\Http\Requests\CreateJobRequest', '#createjobs_form') !!}
<script>
     var createjobRoute = {
        store: "{{ route('job.store') }}",
    };
    initializeCKEditor($(".editor")[0]);
</script>

<script src="{{ asset(mix('js/page-level-js/Job/create.js')) }}"></script>
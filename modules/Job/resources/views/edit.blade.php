<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::model($data, ['route' => ['job.update', $data->id],'id'=>'editjobs_form']) !!}
                        @include('Job::fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
        <!-- /.card -->
    </div>
    </div>
</section>
{!! JsValidator::formRequest('Job\Http\Requests\CreateJobRequest', '#editjobs_form') !!}
<script>
     var editjobRoute = {
        update: "{{ route('job.update', $data->id) }}",
    };
    initializeCKEditor($(".editor")[0]);
</script>

<script src="{{ asset(mix('js/page-level-js/Job/edit.js')) }}"></script>
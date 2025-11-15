<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-default">
                    <div class="card-body">
                        {!! Form::model($data, ['route' => ['years.update', $data->id],'id'=>'edityears_form']) !!}
                        @include('Years::fields')
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
    </div>
    </div>
</section>
{!! JsValidator::formRequest('Years\Http\Requests\CreateYearsRequest', '#edityears_form') !!}

<script>
     var yearsEditRoute = {
        update: "{{ route('years.update', $data->id) }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/AcademicSetup/Years/edit.js')) }}"></script>

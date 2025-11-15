<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-default">
                    <div class="card-body">
                        {!! Form::open(['route' => 'years.store','id'=>'createyears_form']) !!}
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
{!! JsValidator::formRequest('Years\Http\Requests\CreateYearsRequest', '#createyears_form') !!}
<script>
     var yearsCreateRoute = {
        store: "{{ route('years.store') }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/AcademicSetup/Years/create.js')) }}"></script>
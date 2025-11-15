<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::open(['route' => 'circulars.store', 'enctype' => 'multipart/form-data' ,'id'=>'createcirculars_form']) !!}
                    @include('Circulars::fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
        <!-- /.card -->
    </div>
    </div>
</section>
{!! JsValidator::formRequest('Circulars\Http\Requests\CreateCircularRequest', '#createcirculars_form') !!}
<script>
     var createcircularsRoute = {
        store: "{{ route('circulars.store') }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/circulars/create.js')) }}"></script>
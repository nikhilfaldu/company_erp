<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::open(['route' => 'erp-schools.store','id'=>'createerpschools_form']) !!}
                    @include('ERPSchools::fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
        <!-- /.card -->
    </div>
    </div>
</section>
{!! JsValidator::formRequest('ERPSchools\Http\Requests\CreateERPSchoolsRequest', '#createerpschools_form') !!}
<script>
     var createeventRoute = {
        store: "{{ route('erp-schools.store') }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/erpSchools/create.js')) }}"></script>

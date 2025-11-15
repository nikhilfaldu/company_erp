<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::open(['route' => 'salary-increments.store','id'=>'createsalaryincrement_form']) !!}
                    {!! Form::hidden('id', null, ['id' => 'foruserid']) !!}
                    @include('SalaryIncrement::fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
        <!-- /.card -->
    </div>
    </div>
</section>
{!! JsValidator::formRequest('SalaryIncrement\Http\Requests\CreateSalaryIncrementRequest', '#createsalaryincrement_form') !!}
<script>
     var createsalaryIncrementRoute = {
        store: "{{ route('salary-increments.store') }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/salaryincrements/create.js')) }}"></script>
<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::open(['route' => 'expenseType.store','id'=>'createexpenseType_form']) !!}
                    @include('ExpenseType::fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
        <!-- /.card -->
    </div>
    </div>
</section>
{!! JsValidator::formRequest('ExpenseType\Http\Requests\CreateExpenseTypeRequest', '#createexpenseType_form') !!}
<script>
     var createexpenseTypeRoute = {
        store: "{{ route('expenseType.store') }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/ExpenseType/create.js')) }}"></script>
<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::model($data, ['id'=>'editexpenseType_form','route' => ['expenseType.update', $data->id]]) !!}
                    @include('ExpenseType::fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
        <!-- /.card -->
    </div>
    </div>
</section>
{!! JsValidator::formRequest('ExpenseType\Http\Requests\CreateExpenseTypeRequest', '#editexpenseType_form') !!}
<script>
    $("#editexpenseType_form").submit(function() {
        event.preventDefault();
        var form = $(this);
        if ($(this).valid()) {
            var url = "{{ route('expenseType.update',$data->id) }}";
            ajaxHandler(form, url, 'PATCH', '#editexpenseType_form', '#saveexpenseType', '#newExpenseTypeEntry', '#expenseType_table');
            return false;
        }
    });
</script>
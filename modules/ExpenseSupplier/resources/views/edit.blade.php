<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::model($data, ['id'=>'editexpenseSupplier_form','route' => ['expenseSupplier.update', $data->id]]) !!}
                    @include('ExpenseSupplier::fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
        <!-- /.card -->
    </div>
    </div>
</section>
{!! JsValidator::formRequest('ExpenseSupplier\Http\Requests\CreateExpenseSupplierRequest', '#editexpenseSupplier_form') !!}
<script>
    $("#editexpenseSupplier_form").submit(function() {
        event.preventDefault();
        var form = $(this);
        if ($(this).valid()) {
            var url = "{{ route('expenseSupplier.update',$data->id) }}";
            ajaxHandler(form, url, 'PATCH', '#editexpenseSupplier_form', '#saveexpenseSupplier', '#newExpenseSupplierEntry', '#expenseSupplier_table');
            return false;
        }
    });
</script>
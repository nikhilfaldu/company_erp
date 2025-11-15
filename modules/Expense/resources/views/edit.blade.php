<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::model($data, [
                        'id' => 'editexpense_form',
                        'enctype' => 'multipart/form-data',
                        'route' => ['expense.update', $data->id],
                    ]) !!}
                    @include('Expense::fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
        <!-- /.card -->
    </div>
    </div>
</section>
{!! JsValidator::formRequest('Expense\Http\Requests\CreateExpenseRequest', '#editexpense_form') !!}
<script>
     $("#editexpense_form").submit(function() {
         event.preventDefault();
         var form = $(this);
         if ($(this).valid()) {
             var url = "{{ route('expense.update', $data->id) }}";
             ajaxHandler(form, url, 'PATCH', '#editexpense_form', '#saveexpense', '#newExpenseEntry',
                 '#expense_table');
             return false;
         }
     });

    $(".check-field").hide();
    $(".reference-field").hide();

    setTimeout(() => {
        $("#payment_mode").val("{{ $data->payment_mode }}").trigger("change");
    }, 500);
    $(document).on("change", "#payment_mode", function() {
        var selectedOption = $(this).val();
        if (selectedOption == "CHEQUE") {
            $(".check-field").show();
            $(".reference-field").hide();
        } else if (selectedOption == "ONLINE") {
            $(".reference-field").show();
            $(".check-field").hide();
        } else {
            $(".check-field").hide();
            $(".reference-field").hide();
        }
    });
</script>

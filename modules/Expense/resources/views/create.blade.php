<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::open(['route' => 'expense.store', 'id' => 'createexpense_form', 'enctype' => 'multipart/form-data']) !!}
                    @include('Expense::fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
        <!-- /.card -->
    </div>
    </div>
</section>
{!! JsValidator::formRequest('Expense\Http\Requests\CreateExpenseRequest', '#createexpense_form') !!}
<script>
    var createexpenseRoute = {
        store: "{{ route('expense.store') }}",
    };

    $(document).ready(function () {
    $(".check-field").hide();
    $(".reference-field").hide();
    $("#payment_mode").change(function () {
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
});

    Dropzone.autoDiscover = false;

    var myDropzone = new Dropzone("#my-dropzone", {
        url: "{{ route('expense.store') }}",
        autoProcessQueue: false,
        maxFilesize: 2,
        acceptedFiles: ".pdf,.xlsx,.xls,.txt,.doc,.docx,.png,.jpg,.jpeg,.gif",
        addRemoveLinks: true,
        dictDefaultMessage: "Drag and drop files here or click to upload",
        maxFiles: 10,
        parallelUploads: 10,
        uploadMultiple: true,
        init: function() {
            var submitButton = document.getElementById("saveexpense");
            var myDropzone = this;

            submitButton.addEventListener("click", function(e) {
                e.preventDefault();
                e.stopPropagation();
                if($('#createexpense_form').valid()) {
                    myDropzone.on('sending', function(file, xhr, formData) {
                        var formDataArray = $('#createexpense_form').serializeArray();
                        formDataArray.forEach(function(field) {
                            formData.append(field.name, field.value);
                        });
                    });

                    if (myDropzone.getQueuedFiles().length > 0) {
                        myDropzone.processQueue();
                    } else {
                        submitFormWithAjax();
                    }
                 }
            });

            this.on("successmultiple", function(files, response) {
                if (response.success) {
                    toastr.success(response.success);
                    $('#createexpense_form').get(0).reset();
                    $('#newExpenseEntry').find(".close").trigger("click");
                    $('#expense_table').DataTable().draw();
                }
            });

            this.on("error", function(file, response) {
                toastr.error(response)
            });

            function submitFormWithAjax() {
                var form =  $('#createexpense_form')[0];
                if($('#createexpense_form').valid()) {
                    ajaxHandler(form, createexpenseRoute.store, 'post', '#createexpense_form', '#saveexpense','#newExpenseEntry','#expense_table');
                }
            }
        }
    });
</script>

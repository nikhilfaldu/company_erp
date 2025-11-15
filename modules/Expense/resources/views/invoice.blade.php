<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    @if (isset($data) && count($data->files) > 0)
                        <div class="dropzone">
                            @foreach ($data->files as $file)
                                <div class="dz-preview dz-file-preview">
                                    <div class="dz-image"><img data-dz-thumbnail=""></div>
                                    <div class="dz-details">
                                        <div class="dz-filename"><span data-dz-name="">{{ $file->file }}</span>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-around">
                                        <a class="dz-remove btn"
                                            href="{{ route('invoice.downloadRemove', ['id' => $file->id, 'type' => 'download']) }}"
                                            data-dz-remove=""><i class="fa fa-download"></i></a>
                                        <a class="dz-remove dz-remove-file btn"
                                            data-url="{{ route('invoice.downloadRemove', ['id' => $file->id, 'type' => 'remove']) }}"
                                            href="#" data-dz-remove=""><i class="fa fa-trash"></i></a>

                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    <div class="dropzone" id="my-dropzone"></div>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    $(document).on("click", ".dz-remove-file", function() {
        let url = $(this).attr("data-url");
        let context = this
        let params = $.extend({}, doAjax_params_default);
        params["url"] = url;
        params["requestType"] = `GET`;
        params["successCallbackFunction"] = function successCallbackFunction(
            result
        ) {
            $(context).parent().parent().hide();
            toastr.success(result.success);

        };
        commonAjax(params);
    });

    Dropzone.autoDiscover = false;

    var myDropzone = new Dropzone("#my-dropzone", {
        url: "{{ route('invoice.uploadInvoice', $data->id) }}",
        autoProcessQueue: true,
        maxFilesize: 2,
        acceptedFiles: ".pdf,.xlsx,.xls,.txt,.doc,.docx,.png,.jpg,.jpeg,.gif",
        addRemoveLinks: true,
        dictDefaultMessage: "Drag and drop files here or click to upload",
        maxFiles: 10,
        parallelUploads: 10,
        uploadMultiple: true,
        headers: {
            "X-CSRF-TOKEN": $('input[name="_token"]').attr("value"),
        },
        init: function() {
            this.on("successmultiple", function(files, response) {
                if (response.success) {
                    toastr.success(response.success);
                    $('#newExpenseEntry').find(".close").trigger("click");
                }
            });

            this.on("error", function(file, response) {
                toastr.error(response);
            });
        }
    });
</script>

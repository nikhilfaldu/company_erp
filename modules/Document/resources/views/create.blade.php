<!-- create.blade.php -->
<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::open(['enctype' => 'multipart/form-data', 'id' => 'createDocuments_form']) !!}
                    @include('Document::fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
</section>
{!! JsValidator::formRequest('Document\Http\Requests\CreateDocumentRequest', '#createDocuments_form') !!}
<script>
    var createdocumentsRoute = {
        store: "{{ route('documents.store') }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/documents/create.js')) }}"></script>
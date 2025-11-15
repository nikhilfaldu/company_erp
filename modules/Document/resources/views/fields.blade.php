@php
    $otherCategory = \DB::table('document_categories')->where('category_name', 'Others')->first();
    $otherCategoryId = $otherCategory ? $otherCategory->id : null;
@endphp

<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            {!! Form::label('document_name', 'Document Name *', ['class' => 'form-label']) !!}
            {!! Form::text('document_name', null, [
                'class' => 'form-control',
                'placeholder' => 'Enter Document Name',
                'required' => 'required',
            ]) !!}
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            {!! Form::label('upload_file', 'Document File (PDF, Image, or TXT Only) *', ['class' => 'form-label']) !!}
            <br />
            {!! Form::file('upload_file', [
                'class' => 'form-control-file',
                'accept' => '.pdf,.jpg,.jpeg,.png,.txt',
                'required' => 'required',
            ]) !!}
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            {!! Form::label('category_id', 'Category *', ['class' => 'form-label']) !!}
            <?php
            $categories = \DB::table('document_categories')->pluck('category_name', 'id')->toArray();
            ?>
            {!! Form::select('category_id', $categories, null, [
                'class' => 'form-control',
                'id' => 'category_id',
                'required' => 'required',
                'placeholder' => 'Select a category',
            ]) !!}
        </div>
    </div>
    <div class="col-md-12 d-none" id="other_category_group">
        <div class="form-group">
            {!! Form::label('other_category', 'Other Category *', ['class' => 'form-label']) !!}
            {!! Form::text('other_category', null, [
                'class' => 'form-control',
                'id' => 'other_category',
                'placeholder' => 'Enter custom category',
            ]) !!}
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            {!! Form::label('description', 'Description', ['class' => 'form-label']) !!}
            {!! Form::textarea('description', null, [
                'class' => 'form-control',
                'placeholder' => 'Enter description (optional)',
                'rows' => 3,
            ]) !!}
        </div>
    </div>
    <div class="col-md-12" style="display: none;">
        <div class="form-group">
            {!! Form::hidden('user_id', isset($userId) ? $userId : request()->user_id ?? '') !!}
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            {!! Form::submit('Submit', ['id' => 'savedocuments', 'class' => 'btn btn-primary']) !!}
            <button type="button" class="btn btn-secondary ml-2" data-dismiss="modal">Cancel</button>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        const otherCategoryId = '{{ $otherCategoryId }}';

        function toggleOtherCategory() {
            const selectedValue = $('#category_id').val();
            const $otherCategoryGroup = $('#other_category_group');
            const $otherCategoryInput = $('#other_category');
            if (selectedValue && otherCategoryId && selectedValue === otherCategoryId.toString()) {
                $otherCategoryGroup.removeClass('d-none');
                $otherCategoryInput.prop('required', true);
            } else {
                $otherCategoryGroup.addClass('d-none');
                $otherCategoryInput.prop('required', false).val('');
            }
        }

        $('#category_id').select2({
            placeholder: 'Select a category',
            allowClear: true,
            closeOnSelect: true,
            width: '100%'
        }).on('select2:select select2:unselect', function(e) {
            toggleOtherCategory();
        });

        setTimeout(() => {
            $('#category_id').trigger('change.select2');
            toggleOtherCategory();
        }, 100);
    });
</script>

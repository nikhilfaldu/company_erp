@php
    $otherCategory = \DB::table('document_categories')->where('category_name', 'Others')->first();
    $otherCategoryId = $otherCategory ? $otherCategory->id : null;
    $resignationCategory = \DB::table('document_categories')->where('category_name', 'Resignation Letter')->first();
    $defaultCategoryId = $resignationCategory ? $resignationCategory->id : ($otherCategory ? $otherCategory->id : null);
    $categories = \DB::table('document_categories')->pluck('category_name', 'id')->toArray();
    $noticeServed = $inactiveDetails->notice_period_served ?? 'no';
    $handoverCompleted = $inactiveDetails->handover_completed ?? 'yes';
@endphp

{!! Form::open([
    'id' => 'inactiveUserDetailsForm',
    'url' => route('users.storeInactiveUserDetails', $users->id),
    'method' => 'POST',
    'enctype' => 'multipart/form-data',
]) !!}
<div class="modal-body">
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="last_working_day" class="form-label">Last Working Day *</label>
            {!! Form::text('last_working_day', $inactiveDetails->last_working_day ?? null, [
                'class' => 'form-control datepicker',
                'id' => 'last_working_day',
                'placeholder' => 'YYYY-MM-DD',
                'readonly',
            ]) !!}

        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Notice Period Served *</label>
            <div class="d-flex align-items-center gap-3">
                <div class="form-check">
                    {!! Form::radio('notice_period_served', 'yes', $noticeServed === 'yes', [
                        'id' => 'notice_yes',
                        'class' => 'form-check-input',
                    ]) !!}
                    <label class="form-check-label" for="notice_yes">Yes</label> &nbsp;&nbsp;
                </div>
                <div class="form-check">
                    {!! Form::radio('notice_period_served', 'no', $noticeServed === 'no', [
                        'id' => 'notice_no',
                        'class' => 'form-check-input',
                    ]) !!}
                    <label class="form-check-label" for="notice_no">No</label>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3 d-none" id="notice_days_wrapper">
            <label for="notice_period_days" class="form-label">Notice Period Days *</label>
            {!! Form::number('notice_period_days', $inactiveDetails->notice_period_days ?? null, [
                'class' => 'form-control',
                'id' => 'notice_period_days',
                'placeholder' => 'No. of days',
                'min' => '0',
            ]) !!}
        </div>

        <div class="col-md-6 mb-3">
            <label for="resignation_reason" class="form-label">Resignation Reason *</label>
            {!! Form::select(
                'resignation_reason',
                [
                    '' => 'Select Resignation Reason',
                    'Better opportunity' => 'Better opportunity',
                    'Higher education' => 'Higher education',
                    'Personal reasons' => 'Personal reasons',
                    'Work culture' => 'Work culture',
                    'Compensation' => 'Compensation',
                    'Relocation' => 'Relocation',
                    'Health reasons' => 'Health reasons',
                    'Other' => 'Other',
                ],
                $inactiveDetails->resignation_reason ?? null,
                ['class' => 'form-control', 'id' => 'resignation_reason'],
            ) !!}
        </div>

        <div class="col-md-6 mb-3 d-none" id="other_reason_group">
            <label for="other_reason_text" class="form-label">Other Reason *</label>
            {!! Form::text('other_reason_text', $inactiveDetails->other_reason_text ?? null, [
                'class' => 'form-control',
                'id' => 'other_reason_text',
                'placeholder' => 'Specify other reason',
            ]) !!}
        </div>

        <div class="col-md-6 mb-3">
            <label for="termination_reason" class="form-label">If Terminated, Reason</label>
            {!! Form::text('termination_reason', $inactiveDetails->termination_reason ?? null, [
                'class' => 'form-control',
                'placeholder' => 'e.g. Performance, Misconduct',
            ]) !!}
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Handover Completed? *</label>
            <div class="d-flex gap-3">
                <div class="form-check">
                    {!! Form::radio('handover_completed', 'yes', $handoverCompleted === 'yes', [
                        'id' => 'handover_yes',
                        'class' => 'form-check-input',
                    ]) !!}
                    <label class="form-check-label" for="handover_yes">Yes</label> &nbsp;&nbsp;
                </div>
                <div class="form-check">
                    {!! Form::radio('handover_completed', 'no', $handoverCompleted === 'no', [
                        'id' => 'handover_no',
                        'class' => 'form-check-input',
                    ]) !!}
                    <label class="form-check-label" for="handover_no">No</label>
                </div>
            </div>
        </div>


        <div class="col-md-12 mb-3">
            <label class="form-label">Upload Files (Resignation Letter, Clearance, etc.)</label>
            <div id="file-upload-wrapper">
                @if ($inactiveDetails && $inactiveDetails->inactiveDocuments->count() > 0)
                    <table class="table table-bordered mb-3">
                        <thead>
                            <tr>
                                <th>Document</th>
                                <th>Category</th>
                                <th>Other Category</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($inactiveDetails->inactiveDocuments as $document)
                                {{-- <tr class="file-upload-row"> --}}
                                <tr class="file-upload-row" id="row_{{ $document->id }}">
                                    <td>
                                        <label for="upload_file_{{ $document->id }}" class="form-label">
                                            File (Replacing: <strong>{{ basename($document->upload_file) }}</strong>)
                                        </label>
                                        {!! Form::file('upload_file[' . $document->id . ']', [
                                            'class' => 'form-control',
                                            'accept' => '.pdf,.doc,.docx,.jpg,.jpeg,.png',
                                            'id' => 'upload_file_' . $document->id,
                                        ]) !!}
                                    </td>
                                    <td>
                                        {!! Form::select('category_id[' . $document->id . ']', $categories, $document->category_id, [
                                            'class' => 'form-control document-category-select',
                                            'placeholder' => 'Select a category',
                                        ]) !!}
                                    </td>
                                    <td>
                                        {!! Form::text('other_category[' . $document->id . ']', $document->other_category ?? null, [
                                            'class' => 'form-control document-other-category',
                                            'placeholder' => 'Enter custom category',
                                            'disabled' => $document->category_id != $otherCategoryId,
                                        ]) !!}
                                    </td>
                                    <td>
                                        <button type="button" class="deleteDocumentEntry btn btn-danger btn-sm"
                                            title="Delete" data-documentid="{{ $document->id }}">
                                            <i class="fas fa-trash text-white"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif

                <table class="table table-bordered" id="new-files-table">
                    <thead>
                        <tr>
                            <th>Document</th>
                            <th>Category</th>
                            <th>Other Category</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="file-upload-row">
                            <td>
                                {!! Form::file('upload_file[new][]', [
                                    'class' => 'form-control',
                                    'accept' => '.pdf,.doc,.docx,.jpg,.jpeg,.png',
                                    'id' => 'upload_file_new_0',
                                ]) !!}
                            </td>
                            <td>
                                {!! Form::select('category_id[new][]', $categories, $defaultCategoryId, [
                                    'class' => 'form-control document-category-select',
                                    'placeholder' => 'Select a category',
                                ]) !!}
                            </td>
                            <td>
                                {!! Form::text('other_category[new][]', null, [
                                    'class' => 'form-control document-other-category',
                                    'placeholder' => 'Enter custom category',
                                    'disabled' => true,
                                ]) !!}
                            </td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm remove-file-row"><i
                                        class="fas fa-trash text-white"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <button type="button" id="add-more-files" class="btn btn-sm btn-outline-dark mt-2">
                + Add More Files
            </button>
            <small class="form-text text-muted d-block mt-2">
                Allowed: PDF, DOC, DOCX, JPG, PNG. You can upload multiple files.
            </small>
        </div>

        <div class="col-md-12">
            {!! Form::submit('Submit', ['class' => 'btn btn-primary', 'id' => 'saveinactiveuser']) !!}
            <button data-dismiss="modal" class="btn btn-secondary ml-2">Cancel</button>

        </div>
    </div>
</div>
{!! Form::close() !!}

<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        const otherCategoryId = '{{ $otherCategoryId }}';
        const resignationCategoryId = '{{ $resignationCategory->id ?? '' }}';

        function toggleOtherReason() {
            const selected = $('#resignation_reason').val();
            const $otherReasonGroup = $('#other_reason_group');
            const $otherReasonInput = $('#other_reason_text');
            if (selected === 'Other') {
                $otherReasonGroup.removeClass('d-none');
                $otherReasonInput.prop('required', true);
            } else {
                $otherReasonGroup.addClass('d-none');
                $otherReasonInput.prop('required', false).val('');
            }
        }

        function toggleDocumentOtherCategory($row) {
            const $categorySelect = $row.find('.document-category-select');
            const $otherCategoryInput = $row.find('.document-other-category');
            if ($categorySelect.val() === otherCategoryId) {
                $otherCategoryInput.prop('disabled', false).prop('required', true);
            } else {
                $otherCategoryInput.prop('disabled', true).prop('required', false).val('');
            }
        }

        function toggleNoticeDays() {
            const $noticeDaysWrapper = $('#notice_days_wrapper');
            const $noticePeriodDays = $('#notice_period_days');
            if ($('#notice_yes').is(':checked')) {
                $noticeDaysWrapper.removeClass('d-none');
                $noticePeriodDays.prop('required', true);
            } else {
                $noticeDaysWrapper.addClass('d-none');
                $noticePeriodDays.prop('required', false).val('');
            }
        }

        // Initialize Select2 for document categories
        $('.document-category-select').select2({
            placeholder: 'Select a category',
            allowClear: true,
            closeOnSelect: true,
            width: '100%'
        }).on('select2:select select2:unselect', function() {
            toggleDocumentOtherCategory($(this).closest('.file-upload-row'));
        });

        let fileRowIndex = 0;
        $('#add-more-files').on('click', function() {
            fileRowIndex++;
            const fileInput = `
            <tr class="file-upload-row">
                <td>
                    <input type="file" name="upload_file[new][${fileRowIndex}]" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" id="upload_file_new_${fileRowIndex}">
                </td>
                <td>
                    <select name="category_id[new][${fileRowIndex}]" class="form-control document-category-select">
                        <option value="">Select a category</option>
                        @foreach ($categories as $id => $name)
                            <option value="{{ $id }}" {{ $id == $defaultCategoryId ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="text" name="other_category[new][${fileRowIndex}]" class="form-control document-other-category" placeholder="Enter custom category" disabled>
                </td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm remove-file-row"><i class="fas fa-trash text-white"></i></button>
                </td>
            </tr>
        `;
            $('#new-files-table tbody').append(fileInput);
            const $newRow = $('#new-files-table tbody tr:last');
            $newRow.find('.document-category-select').select2({
                placeholder: 'Select a category',
                allowClear: true,
                closeOnSelect: true,
                width: '100%'
            }).on('select2:select select2:unselect', function() {
                toggleDocumentOtherCategory($(this).closest('.file-upload-row'));
            });
            toggleDocumentOtherCategory($newRow);
        });

        $('#file-upload-wrapper').on('click', '.remove-file-row', function() {
            const $row = $(this).closest('.file-upload-row');
            $row.find('.document-category-select').select2('destroy');
            $row.remove();
        });

        $('#resignation_reason').on('change', toggleOtherReason).trigger('change');
        $('input[name="notice_period_served"]').on('change', toggleNoticeDays).trigger('change');
        $('.file-upload-row').each(function() {
            toggleDocumentOtherCategory($(this));
        });

        $('#inactiveUserDetailsForm').on('submit', function(event) {
            event.preventDefault();
            $('.invalid-feedback').remove();
            $('.is-invalid').removeClass('is-invalid');

            let isValid = true;

            const lastWorkingDay = $('#last_working_day').val();
            const resignationReason = $('#resignation_reason').val();

            if (!lastWorkingDay) {
                isValid = false;
                $('#last_working_day').addClass('is-invalid')
                    .after('<div class="invalid-feedback">Last Working Day is required.</div>');
            }

            if (!resignationReason) {
                isValid = false;
                $('#resignation_reason').addClass('is-invalid')
                    .after('<div class="invalid-feedback">Resignation Reason is required.</div>');
            }

            if (!isValid) {
                return;
            }

            const form = this;
            const formData = new FormData(form);
            ajaxHandlercircular(
                form,
                '{{ route('users.storeInactiveUserDetails', $users->id) }}',
                'post',
                '#inactiveUserDetailsForm',
                '#saveinactiveuser',
                '#newUserEntry',
                '#user_table'
            );
        });

        $(document).on("click", ".deleteDocumentEntry", function() {
            var documentid = $(this).attr("data-documentid");
            var baseUrl = documentsRoute.delete;
            var url = baseUrl.replace(":documentid", documentid);

            var params = $.extend({}, doAjax_params_default);
            params["url"] = url;
            params["requestType"] = "DELETE";
            params["successCallbackFunction"] = function(result) {
                toastr.success(result.success);

                $("#row_" + documentid).fadeOut(300, function() {
                    $(this).remove();

                    $('.document-category-select').select2({
                        placeholder: 'Select a category',
                        allowClear: true,
                        closeOnSelect: true,
                        width: '100%'
                    }).on('select2:select select2:unselect', function() {
                        toggleDocumentOtherCategory($(this).closest(
                            '.file-upload-row'));
                    });
                });
            };
            var calert = function() {
                commonAjax(params);
            };
            commonAlert(calert);
        });
    });
</script>

let columns = [
    {
        data: 'action',
        name: 'action',
        orderable: false
    },
    {
        data: 'date',
        name: 'date',
    },
    {
        data: 'notes',
        name: 'notes',
    },
    {
        data: 'created_by',
        name: 'created_by',
        defaultContent: 'N/A',
    },
    {
        data: 'updated_by',
        name: 'updated_by',
        defaultContent: 'N/A',
    },
    {
        data: 'status',
        name: 'status',
    },
];

let table = commonDatatable('#followp_table', followupRoute.index, columns);

$("#createfollowup_form").submit(function(event) {
    event.preventDefault();
    var form = $(this);
    if ($(this).valid()) {
        let params = $.extend({}, doAjax_params_default);
        let url = form.data('followup-id') ? followupRoute.update.replace(':id', form.data('followup-id')) : followupRoute.store;
        params["requestType"] = form.data('followup-id') ? 'PATCH' : 'POST';
        params["url"] = url;
        params["data"] = form.serialize();

        params["successCallbackFunction"] = function successCallbackFunction(result) {
            table.draw();
            $(form).get(0).reset();
            form.removeData('followup-id'); // Clear followup-id after submission
            $('#modeltitle').html('Add New Entry'); // Reset modal title
            toastr.success(result.success);
            $('#newCareerFollowUpEntry').modal('hide');
        };
        commonAjax(params);
    }
});

$("body").delegate("#date", "focusin", function() {
    $(this).datepicker({
        dateFormat: 'yy-mm-dd',
        changeMonth: true,
        changeYear: true,
        minDate: new Date(startYearDate),
        maxDate: new Date(endYearDate),
    });
});

$("body").delegate("#time", "focusin", function() {
    $(this).datetimepicker({
        format: 'hh:mm A',
    });
});

$(document).on('click', '.folloup-status', function() {
    let params = $.extend({}, doAjax_params_default);
    let id = $(this).attr("data-statusFollowupid");
    let url = followupRoute.status;
    url = url.replace(":id", id);
    params["requestType"] = `PATCH`;
    params["url"] = url;
    params["data"] = {
        'status': $(this).val()
    };

    params["successCallbackFunction"] = function successCallbackFunction(result) {
        table.draw();
        toastr.success(result.success);
    };
    params["errorCallbackFunction"] = function(xhr, status, error) {
        console.error('Status update AJAX error:', {
            status: status,
            error: error,
            response: xhr.responseJSON,
            url: url,
            id: id
        });
        toastr.error('Failed to update status: ' + (xhr.responseJSON?.message || error));
    };
    let calert = function calert() {
        commonAjax(params);
    };
    commonAlert(calert);
});

$(document).on('click', '.deleteFollowp', function() {
    let id = $(this).attr('data-Followupid');
    let url = followupRoute.delete;
    url = url.replace(':id', id);

    let params = $.extend({}, doAjax_params_default);
    params['url'] = url;
    params['requestType'] = `DELETE`;
    params['successCallbackFunction'] = function successCallbackFunction(result) {
        table.draw();
        toastr.success(result.success);
    };
    let calert = function calert() {
        commonAjax(params);
    };
    commonAlert(calert);
});

$(document).on('click', '.editFollowup', function() {
    let followupId = $(this).attr('data-Followupid');
    let url = followupRoute.edit.replace(':id', followupId);

    let params = $.extend({}, doAjax_params_default);
    params['url'] = url;
    params['requestType'] = 'GET';
    params['successCallbackFunction'] = function successCallbackFunction(result) {
        $('#modeltitle').html('Edit Followup Entry');
        $('#createfollowup_form').data('followup-id', followupId); // Set followup ID for update
        $('#createfollowup_form #notes').val(result.notes);
        $('#createfollowup_form #date').val(result.date);
        $('#createfollowup_form #time').val(result.time);
        $('#newCareerFollowUpEntry').modal('show');
    };
    commonAjax(params);
});
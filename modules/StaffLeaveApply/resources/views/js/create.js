$("#createleaveapply_form").submit(function (event) {
    event.preventDefault();
    var form = $(this);
    if ($(this).valid()) {
        if ($('.proxy_check:checked').length == $('.proxy_check').length) {
            ajaxHandler(form, createLeaveApplyRoute.store, 'post', '#createleaveapply_form', '#saveleave', '#newLeaveEntry', '#leaveapply_table');
            window.setTimeout(function () {
                if (document.referrer.includes('/first-leaveapproval')) {
                    window.location.href = '/first-leaveapproval';
                } else if (document.referrer.includes('/second-leaveapproval')) {
                    window.location.href = '/second-leaveapproval';
                }
                else {
                    window.location.href = '/leaveapply';
                }
            }, 1000);

        } else {
            toastr.error("Please Assign All Proxy Before Submit !!");
            return false;
        }
    }
});


$('#created_by').prop('disabled', true);

$(document).on('click', '.addproxy', function () {
    var selecteddate = $(this).attr('data-selectdate');
    var facultyid = $(this).attr("data-facultyid");

    var params = $.extend({}, doAjax_params_default);
    params['url'] = createLeaveApplyRoute.availablefaculty;
    params['data'] = 'classroom=' + $(this).attr('data-classid') + '&slotid=' + $(this).attr('data-slotid');
    params['requestType'] = `GET`;
    params['successCallbackFunction'] = function successCallbackFunction(result) {
        $('#modeltitle').html("Assign Proxy (" + selecteddate + ")");
        $("#createContent").html(result);
        $("#proxydate").val(selecteddate)
        $("#proxy_assigned_by").val(facultyid);
    }
    commonAjax(params);
})

$(document).ready(function () {
    function disableDays(date) {
        var disabledDays = disabledaysArr;

        var day = date.getDay();
        var string = jQuery.datepicker.formatDate('dd-mm-yy', date);
        var isDisabled = ($.inArray(string, disabledDays) != -1);

        return [day != 0 && !isDisabled];
    };

    var year = (new Date).getFullYear();

    $("#add_start_date").datepicker({
        dateFormat: 'yy-mm-dd',
        changeMonth: true,
        changeYear: false,
        beforeShowDay: disableDays,
        minDate: new Date(year, 0, 1),
        maxDate: new Date(year, 11, 31),
        onSelect: function (dateStr) {
            $("#add_end_date").val(dateStr);
            $("#add_end_date").datepicker("option", {
                minDate: new Date(dateStr)
            });
            $('#add_end_date').prop("disabled", false);
            if ($("#add_start_date").val() == $("#add_end_date").val()) {
                $('#half_leave').prop("disabled", false);
            } else {
                $('#half_leave').prop('checked', false);
                $('#half_leave').prop("disabled", true);
            }
            $('#created_by').prop('disabled', false);
        }
    });
    $("#add_end_date").datepicker({
        dateFormat: 'yy-mm-dd',
        changeMonth: true,
        changeYear: false,
        minDate: new Date(year, 0, 1),
        maxDate: new Date(year, 11, 31),
        beforeShowDay: disableDays,
        onSelect: function (dateStr) {
            if ($("#add_start_date").val() == $("#add_end_date").val()) {
                $('#half_leave').prop("disabled", false);
            } else {
                $('#half_leave').prop('checked', false);
                $('#half_leave').prop("disabled", true);
            }
        }
    });
});
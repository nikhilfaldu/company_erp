$("#createcareer_form").submit(function() {
    event.preventDefault();
    let form = $(this)[0];
    if ($(this).valid()) {
        ajaxHandlercircular(form,
            careerCreateRoute.store,
            'post',
            '#createcareer_form',
            '#savecareer',
            '#newCareerEntry',
            '#career_table'
        );
        return false;
    }
});

$(document).ready(function() {
    $.ajax({
        url: '/job-titles',
        type: 'GET',
        success: function(response) {
            let select = $('#job_title');
            select.empty();
            select.append('<option value="">Select Job Title</option>');
            $.each(response.job_titles, function(index, title) {
                select.append(`<option value="${title}">${title}</option>`);
            });
        },
        error: function() {
            toastr.error('Failed to load job titles.');
        }
    });
});

$("#department").change(function () {
    let params = $.extend({}, doAjax_params_default);
    params["url"] = window.location.origin + checkHost() + '/ajax/classroom';
    params["requestType"] = `GET`;
    params["data"] = {
        department: $(this).val(),
    };
    params["successCallbackFunction"] = function successCallbackFunction(response) {
        let select = $(".classroom-data");
        select.empty();
        select.append($('<option value="">Select Classroom</option>'));
        $.each(response.classlist, function (index, value) {
            select.append(
                $('<option value="' + value.id + '">' + value.class_name + "</option>")
            );
        });
    };
    commonAjax(params);
});

$(document).ready(function () {
    var workRowId = 1;

    function addWorkRow() {
        workRowId++;
        $('#work_experience_table').append(
            '<tr id="work_row' + workRowId + '">\
                <td><input type="text" name="work_experience[]" class="form-control" placeholder="e.g., 5 Years" /></td>\
                <td><input type="text" name="previous_company[]" class="form-control" placeholder="Enter Previous Company" /></td>\
                <td><input type="text" name="start_duration[]" class="form-control datepicker" readonly placeholder="e.g., 2018" /></td>\
                <td><input type="text" name="end_duration[]" class="form-control datepicker" readonly placeholder="e.g., 2020" /></td>\
                <td><input type="text" name="designation[]" class="form-control" placeholder="Enter Designation" /></td>\
                <td><button type="button" name="remove_work" id="' + workRowId + '" class="btn btn_remove_work">❌</button></td>\
            </tr>'
        );
    }

    function removeWorkRow(button) {
        var button_id = button.attr("id");
        $('#work_row' + button_id).remove();
    }

    $("#add_work_exp").click(addWorkRow);

    $(document).on('click', '.btn_remove_work', function () {
        removeWorkRow($(this));
    });
});
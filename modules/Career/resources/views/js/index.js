let columns = [
    {
        data: 'action',
        name: 'action',
        orderable: false
    },
    {
        data: 'transfer_to',
        name: 'transfer_to',
        orderable: false
    },
    {
        data: 'status',
        name: 'status',
    },
    {
        data: 'date',
        name: 'date',
        defaultContent: 'N/A',
    },
    {
        data: 'full_name',
        name: 'full_name',
    },
    {
        data: 'contact_number',
        name: 'contact_number',
        defaultContent: 'N/A',
    },
    {
        data: 'email',
        name: 'email',
        defaultContent: 'N/A',
    },
    {
        data: 'title',
        name: 'title',
        defaultContent: 'N/A',
    },
    {
        data: 'upload_file',
        name: 'upload_file',
        render: function (data) {
            if (data) {
                let fileName = data.split('/').pop();
                return `<a href="/storage/careers/${fileName}" target="_blank" class="text-info">View File</a>`;
            } else {
                return 'N/A';
            }
        }
    },
    {
        data: 'address',
        name: 'address',
        defaultContent: 'N/A',
    },
    {
        data: 'message',
        name: 'message',
        defaultContent: 'N/A',
    },
    {
        data: 'created_at',
        name: 'created_at',
    },
];

let data = function (d) {
    d.start_date = $('#start_date').val();
    d.end_date = $('#end_date').val();
    d.status = $('#enq_status').val();
    d.department = $('#department_filter').val();
    d.classroom = $('#classroom-filter').val();
}

let table = commonDatatable('#career_table', careerRoute.index, columns, data);

function tablescroll() {
    $('html, body').animate({
        scrollTop: $("#career_table").offset().top
    }, 1000);
}

$("#filter").on('click', function (event) {
    event.preventDefault();
    tablescroll();
    table.draw();
});

$('#filterreset').click(function () {
    event.preventDefault();
    $('#start_date').val("");
    $('#end_date').val("");
    $('#status').val("").trigger('change');
    $('#department_filter').val("").trigger('change');
    $('#classroom-filter').val("").trigger('change');
    tablescroll();
    table.draw();
});

$(".nav-status").on('click', function (event) {
    event.preventDefault();
    $('#enq_status').val($(this).attr('data-value'));
    tablescroll();
    table.draw();
});

$(document).on('click', '.deleteCareer', function () {
    let careerID = $(this).attr('data-careerID');
    let url = careerRoute.delete;
    url = url.replace(':careerID', careerID);

    let params = $.extend({}, doAjax_params_default);
    params['url'] = url;
    params['requestType'] = `DELETE`;
    params['successCallbackFunction'] = function successCallbackFunction(result) {
        toastr.success(result.success);
        table.draw();
    }
    let calert = function calert() {
        commonAjax(params);
    }
    commonAlert(calert);
});

$(document).on("click", ".viewStatusHistory", function () {
    let careerId = $(this).data("careerid");

    let url = careerRoute.statusHistory;
    url = url.replace(":id", careerId);

    $("#statusHistoryContent").html('<p class="text-muted">Loading...</p>');
    $("#statusHistoryModal").modal("show");

    $.ajax({
        url: url,
        type: "GET",
        success: function (result) {
            $("#modeltitle").html("Career Statuses");
            $("#createContent").html(result);
        }
    });
});

$(document).on("click", ".viewCareerDetails", function () {
    let careerId = $(this).data("careerid");

    let url = careerRoute.careerDetails;
    url = url.replace(":id", careerId);

    $("#careerDetailsContent").html('<p class="text-muted">Loading...</p>');
    $("#careerDetailsModal").modal("show");

    $.ajax({
        url: url,
        type: "GET",
        success: function (result) {
            $("#modeltitle").html("Career Details");
            $("#createContent").html(result);
        }
    });
});

$(document).on("click", "#addCareerEntry", function () {
    let params = $.extend({}, doAjax_params_default);
    params["url"] = careerRoute.create;
    params["requestType"] = `GET`;
    params["successCallbackFunction"] = function successCallbackFunction(result) {
        $("#modeltitle").html("Add New Career Entry");
        $("#createContent").html(result);
    };
    commonAjax(params);
});

$(document).on("click", ".editCareerEntry", function () {
    let editdid = $(this).attr("data-editCareerid");
    let url = careerRoute.edit;
    url = url.replace(":editdid", editdid);

    let params = $.extend({}, doAjax_params_default);
    params["url"] = url;
    params["requestType"] = `GET`;
    params["successCallbackFunction"] = function successCallbackFunction(result) {
        $("#modeltitle").html("Edit Career Entry");
        $("#createContent").html(result);
        $('#department').trigger('change');
        setTimeout(function () {
            $('#classroom').val($('#classroom_val').val()).trigger('change');
            $.ajax({
                url: careerRoute.job_titles,
                type: 'GET',
                success: function (response) {
                    let select = $('#job_title');
                    select.empty();
                    select.append('<option value="">Select Job Title</option>');
                    $.each(response.job_titles, function (index, title) {
                        let selected = title === $('#job_title').data('selected') ? 'selected' : '';
                        select.append(`<option value="${title}" ${selected}>${title}</option>`);
                    });
                },
                error: function () {
                    toastr.error('Failed to load job titles.');
                }
            });
        }, 1000);
    };
    commonAjax(params);
});

function updateStatusCounts() {
    let params = $.extend({}, doAjax_params_default);
    params["url"] = careerRoute.statusCounts;
    params["requestType"] = "GET";
    params["successCallbackFunction"] = function successCallbackFunction(response) {
        console.log('Status counts response:', response);
        $('#closed span').text(response.statusCounts.CLOSED || 0);
        $('#rejected span').text(response.statusCounts.REJECTED || 0);
        $('#open span').text(response.statusCounts.OPEN || 0);
        $('#shortlisted span').text(response.statusCounts.SHORTLISTED || 0);
        $('#interview span').text(response.statusCounts.INTERVIEW || 0);
        $('#offer span').text(response.statusCounts.OFFER || 0);
        $('#hired span').text(response.statusCounts.HIRED || 0);
    };
    params["errorCallbackFunction"] = function (xhr, status, error) {
        console.error('Status counts AJAX error:', status, error, xhr.responseText);
        toastr.error('Failed to update status counts: ' + (xhr.responseJSON?.message || error));
    };
    commonAjax(params);
}

$(document).on("change", ".career-status", function () {
    let editid = $(this).attr("data-statusCareerid");
    let newStatus = $(this).val();
    $(".enq-status").text(newStatus);
    $("#career_status").val(newStatus);
    let params = $.extend({}, doAjax_params_default);
    let url = careerRoute.statusupdate;
    url = url.replace(":editid", editid);
    params["requestType"] = `PATCH`;
    params["url"] = url;
    params["data"] = {
        status: newStatus,
    };

    params["successCallbackFunction"] = function successCallbackFunction(result) {
        toastr.success(result.success);
        table.draw();
        updateStatusCounts();
    };
    params["errorCallbackFunction"] = function (xhr, status, error) {
        console.error('Status update AJAX error:', status, error, xhr.responseText);
        toastr.error('Failed to update status: ' + (xhr.responseJSON?.message || error));
    };
    commonAjax(params);
});

$(document).ready(function () {
    updateStatusCounts(); // Initialize status counts on page load
    $('.datepicker').datepicker({
        format: 'yyyy-mm-dd',
        autoclose: true,
        todayHighlight: true
    });
});

$("#department_filter").change(function () {
    let params = $.extend({}, doAjax_params_default);
    params["url"] = careerRoute.getclassroomlist;
    params["requestType"] = `GET`;
    params["data"] = {
        department: $(this).val(),
    };
    params["successCallbackFunction"] = function successCallbackFunction(response) {
        let select = $(".classroom-filter");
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
    $(".check-field").hide();
    $(".reference-field").hide();
    $("#payment_mode").change(function () {
        var selectedOption = $(this).val();
        if (selectedOption == "CHEQUE") {
            $(".check-field").show();
            $(".reference-field").hide();
        } else if (selectedOption == "ONLINE" || selectedOption == "GATEWAY") {
            $(".reference-field").show();
            $(".check-field").hide();
        } else {
            $(".check-field").hide();
            (".reference-field").hide();
        }
    });
});

$("#careerfees_form").submit(function () {
    event.preventDefault();
    let form = $(this)[0];
    if ($(this).valid()) {
        ajaxHandler(form,
            careerRoute.storeFees,
            'post',
            '#careerfees_form',
            '#savecareer',
            '#enqFeesPayment',
            '#career_table'
        );
        return false;
    }
});

$(document).on("click", ".exportData", function () {
    var url = careerRoute.export;
    var data = {
        start_date: $('#start_date').val(),
        end_date: $('#end_date').val(),
        status: $('#enq_status').val(),
        department: $('#department_filter').val(),
        classroom: $('#classroom-filter').val()
    };

    exportData(url, data);
});

$(document).ready(function () {
    $('#add_work_exp').on('click', function () {
        var newRow = `
            <tr class="new-row">
                <td>
                    <input type="text" name="work_experience[]" class="form-control w-100 px-2" placeholder="Enter Work Experience (e.g., 5 years)">
                    <input type="hidden" name="experience_ids[]" value="">
                </td>
                <td>
                    <input type="text" name="previous_company[]" class="form-control w-100 px-2" placeholder="Enter Previous Company">
                </td>
                <td>
                    <input type="text" name="start_duration[]" class="form-control datepicker w-100 px-2" readonly placeholder="Enter Start Duration (e.g., 2018)">
                </td>
                <td>
                    <input type="text" name="end_duration[]" class="form-control datepicker w-100 px-2" readonly placeholder="Enter End Duration (e.g., 2020)">
                </td>
                <td>
                    <input type="text" name="designation[]" class="form-control w-100 px-2" placeholder="Enter Designation">
                </td>
                <td>
                    <button type="button" class="btn btn-dark remove-row">
                        <i class="fa fa-trash text-white"></i>
                    </button>
                </td>
            </tr>
        `;
        $('#work_experience_table tbody').append(newRow);

        $('.datepicker').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });
    });

    $(document).on('click', '.remove-row', function () {
        $(this).closest('tr').remove();
    });

    $(document).on("click", ".deleteEducationEntry", function () {
        var did = $(this).attr("data-deleteeventid");
        var url = experienceRoute.delete;
        url = url.replace(":did", did);

        var params = $.extend({}, doAjax_params_default);
        params["url"] = url;
        params["requestType"] = "DELETE";
        params["successCallbackFunction"] = function successCallbackFunction(result) {
            toastr.success(result.success);
            $("#row_" + did).fadeOut(500, function () {
                $(this).remove();
            });
        };
        var calert = function calert() {
            commonAjax(params);
        };
        commonAlert(calert);
    });
});
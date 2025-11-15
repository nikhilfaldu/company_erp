var columns = [
    {
        data: "id",
        name: "id",
        render: function (data, type, full, meta) {
            if (
                full.first_leave_status.replace(/<[^>]+>/g, '')  == "APPROVED" ||
                full.first_leave_status.replace(/<[^>]+>/g, '')  == "Not Required"
            ) {
                return (
                    '<div class="custom-control custom-checkbox"><input class="checkbox-m custom-control-input custom-control-input-success" disabled name="checked[]" type="checkbox" id="request-select_' +
                    data +
                    '"><label for="request-select_' +
                    data +
                    '" class="custom-control-label"></label></div>'
                );
            } else {
                return (
                    '<div class="custom-control custom-checkbox"><input class="checkbox-m custom-control-input custom-control-input-success recordselect" value=' +
                    data +
                    ' name="checked[]" type="checkbox" id="request-select_' +
                    data +
                    '"><label for="request-select_' +
                    data +
                    '" class="custom-control-label"></label></div>'
                );
            }
        },
        orderable: false,
    },
    {
        data: "action",
        name: "action",
        orderable: false,
    },
    {
        data: "user_name",
        name: "users.first_name",
    },
    {
        data: "leave_type_name",
        name: "leave_type.leave_name",
    },

    {
        data: "leave_date",
        name: "leave_date",
    },
    {
        data: "total_days",
        name: "total_days",
    },
    {
        data: "reason",
        name: "reason",
    },
    {
        data: "first_leave_status",
        name: "first_leave_status",
    },
];

var data = function (d) {
    (d.start_date = $("#start_date").val()),
        (d.end_date = $("#end_date").val()),
        (d.status = $("#status").val()),
        (d.leave_type = $("#leave_type").val()),
        (d.username = $("#filteruser").val()),
        (d.department = $("#department_select").val());
};

var table = commonDatatable(
    "#leaveapproval_table",
    firstLeaveRoute.index,
    columns,
    data
);

function tablescroll() {
    $("html, body").animate(
        {
            scrollTop: $("#leaveapproval_table").offset().top,
        },
        1000
    );
}

$("#filterleaveapptable").on("click", function (event) {
    event.preventDefault();
    tablescroll();
    table.draw();
});

$("#filterreset").click(function () {
    event.preventDefault();
    $("#start_date").val("");
    $("#end_date").val("");
    $("#status").val("").trigger("change");
    $("#leave_type").val("").trigger("change");
    $("#filteruser").val("").trigger("change");
    tablescroll();
    table.draw();
});

$(document).on("click", ".leavestatus", function () {
    var leaveid = $(this).attr("data-leaveid");
    var url = firstLeaveRoute.status;
    url = url.replace(":leaveid", leaveid);

    var params = $.extend({}, doAjax_params_default);
    params["url"] = url;
    params["requestType"] = `POST`;
    params["data"] = {
        subbtn: $(this).val(),
    };
    params["successCallbackFunction"] = function successCallbackFunction(data) {
        toastr.success(data.success);
        tablescroll();
        table.draw();
    };

    var calert = function calert() {
        commonAjax(params);
    };
    commonAlert(calert);
});

$("#leaveapproval_table").on("draw.dt", function () {
    $(".multipleapproval").prop("disabled", true);
    $(".multipledelete").prop("disabled", true);
    $("#request-select-all").prop("checked", false);
});

$(".multipleapproval").on("click", function () {
    var id = [];

    $(".recordselect:checked").each(function () {
        id.push($(this).val());
    });

    var params = $.extend({}, doAjax_params_default);
    params["url"] = firstLeaveRoute.multipleapprove;
    params["requestType"] = `POST`;
    params["data"] = {
        id: id,
        subbtn: $(this).val(),
    };
    params["successCallbackFunction"] = function successCallbackFunction(data) {
        toastr.success(data.success);
        tablescroll();
        table.draw();
        $("#request-select-all").prop("checked", false);
        $(".multipleapproval").prop("disabled", true);
    };

    var calert = function calert() {
        commonAjax(params);
    };
    commonAlert(calert);
});

$(".multipledelete").on("click", function () {
    var id = [];

    $(".recordselect:checked").each(function () {
        id.push($(this).val());
    });

    var params = $.extend({}, doAjax_params_default);
    params["url"] = firstLeaveRoute.multipledelete;
    params["requestType"] = `POST`;
    params["data"] = {
        id: id,
    };
    params["successCallbackFunction"] = function successCallbackFunction(data) {
        toastr.success(data.success);
        tablescroll();
        table.draw();
        $("#request-select-all").prop("checked", false);
        $(".multipledelete").prop("disabled", true);
    };

    var calert = function calert() {
        commonAjax(params);
    };
    commonAlert(calert);
});

$(document).on("click", ".exportData", function () {
    var url = firstLeaveRoute.export;
    var data = {
        start_date: $("#start_date").val(),
        end_date: $("#end_date").val(),
        status: $("#status").val(),
        leave_type: $("#leave_type").val(),
        username: $("#filteruser").val(),
        department: $("#department_select").val(),
    };

    exportData(url, data);
});

$("#department_select").trigger("change");

var columns = [
    {
        data: "action",
        name: "action",
        orderable: false,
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
        data: "leave_type_name",
        name: "leave_type.leave_name",
    },
    {
        data: "reason",
        name: "reason",
    },
    {
        data: "first_leave_status",
        name: "first_leave_status",
    },
    {
        data: "second_leave_status",
        name: "second_leave_status",
    },
    {
        data: "final_status",
        name: "final_status",
    }
];

var data = function (d) {
    (d.start_date = $("#start_date").val()),
        (d.end_date = $("#end_date").val()),
        (d.status = $("#status").val()),
        (d.leave_type = $("#leave_type").val());
        (d.user_id = $("#filteruser").val());
};

var table = commonDatatable(
    "#leaveapply_table",
    LeaveApplyRoute.index,
    columns,
    data
);

function tablescroll() {
    $("html, body").animate(
        {
            scrollTop: $("#leaveapply_table").offset().top,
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
    tablescroll();
    table.draw();
});

$(document).on("click", ".deleteLeaveEntry", function () {
    var deleteleaveid = $(this).attr("data-deleteleaveid");
    var url = LeaveApplyRoute.delete;
    url = url.replace(":deleteleaveid", deleteleaveid);

    var params = $.extend({}, doAjax_params_default);
    params["url"] = url;
    params["requestType"] = `DELETE`;
    params["successCallbackFunction"] = function successCallbackFunction(
        result
    ) {
        toastr.success(result.success);
        table.draw();
    };
    var calert = function calert() {
        commonAjax(params);
    };
    commonAlert(calert);
});

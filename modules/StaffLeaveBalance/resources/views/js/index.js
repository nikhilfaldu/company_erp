var columns = [
    {
        data: "action",
        name: "action",
        orderable: false,
    },
    {
        data: "users_name",
        name: "users.first_name",
    },
    {
        data: "for_year",
        name: "for_year",
    },
    {
        data: "leave_name",
        name: "leave_name",
    },
    {
        data: "balance",
        name: "leave_balance.balance",
    }
];

var data = function (d) {
    (d.username = $("#filteruser").val()),
        (d.foryear = $("#filteryear").val()),
        (d.department = $("#department_select").val());
};

var table = commonDatatable(
    "#leavebalance_table",
    leaveBalanceRoute.index,
    columns,
    data
);

function tablescroll() {
    $("html, body").animate(
        {
            scrollTop: $("#leavebalance_table").offset().top,
        },
        1000
    );
}

$("#filterleavebalance").on("click", function (event) {
    event.preventDefault();
    tablescroll();
    table.draw();
});

$("#filterreset").click(function () {
    event.preventDefault();
    $("#filteruser").val("").trigger("change");
    $("#filteryear").val("").trigger("change");
    $("#department_select").val("").trigger("change");
    tablescroll();
    table.draw();
});

$(document).on("click", "#addleavebalanceEntry", function () {
    var url = leaveBalanceRoute.create;

    var params = $.extend({}, doAjax_params_default);
    params["url"] = url;
    params["requestType"] = `GET`;
    params["successCallbackFunction"] = function successCallbackFunction(
        result
    ) {
        $("#modeltitle").html("Add New Leave Balance");
        $("#createContent").html(result);
    };
    commonAjax(params);
});

$(document).on("click", ".editleavebalanceEntry", function () {
    var editdid = $(this).attr("data-editleavebalanceid");
    var url = leaveBalanceRoute.edit;
    url = url.replace(":editdid", editdid);

    var params = $.extend({}, doAjax_params_default);
    params["url"] = url;
    params["requestType"] = `GET`;
    params["successCallbackFunction"] = function successCallbackFunction(
        result
    ) {
        $("#modeltitle").html("Edit Leave Balance");
        $("#createContent").html(result);
    };
    commonAjax(params);
});

$(document).on("click", ".deleteleavebalanceEntry", function () {
    var did = $(this).attr("data-deleteleavebalanceid");
    var url = leaveBalanceRoute.delete;
    url = url.replace(":did", did);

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

$(document).on("click", ".exportData", function () {
    var url = leaveBalanceRoute.export;
    var data = {
        year: $("#filteryear").val(),
        username: $("#filteruser").val(),
        department: $("#department_select").val(),
    };

    exportData(url, data);
});

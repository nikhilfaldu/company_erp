var columns = [
    {
        data: "action",
        name: "action",
        orderable: false,
    },
    {
        data: "for_month",
        name: "for_month",
    },
    {
        data: "created_at",
        name: "created_at",
    },
    {
        data: "net_total",
        name: "net_total",
    },
    {
        data: "created_by",
        name: "created_by",
    },
    {
        data: "payment_status",
        name: "payment_status",
    },
];

var table = commonDatatable(
    "#User_Salary_Generate_table",
    userSalaryListRoute.index,
    columns
);

$(document).on("click", ".SalaryGenerateData", function () {
    var url = userSalaryListRoute.show;

    var params = $.extend({}, doAjax_params_default);
    params["url"] = url;
    params["requestType"] = `GET`;
    params["successCallbackFunction"] = function successCallbackFunction(
        result
    ) {
        $("#modeltitle").html("Users");
        $("#createContent").html(result);
        $("#salary-month").trigger("change");
    };
    commonAjax(params);
});

$(document).on("click", ".deleteSalaryGenerateEntry", function () {
    var SalaryGenerateid = $(this).attr("data-SalaryGenerateid");
    var url = userSalaryListRoute.delete;
    url = url.replace(":SalaryGenerateid", SalaryGenerateid);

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

$(document).on("click", ".SalaryOverview", function () {
    var url = userSalaryListRoute.overview;
    var params = $.extend({}, doAjax_params_default);
    params["url"] = url;
    params["requestType"] = `GET`;
    params["successCallbackFunction"] = function successCallbackFunction(
        result
    ) {
        $("#createContentoverview").html(result);
    };
    commonAjax(params);
});

$(document).on("click", "#filtersalarytable", function () {
    var url = userSalaryListRoute.overview;
    var filtermonth = $("#filtermonth").val();
    var filteryear = $("#filteryear").val();

    var params = $.extend({}, doAjax_params_default);
    params["url"] = url;
    params["requestType"] = `GET`;
    params["data"] = {
        month: filtermonth,
        year: filteryear,
    };
    params["successCallbackFunction"] = function successCallbackFunction(
        result
    ) {
        $("#createContentoverview").html(result);
    };
    commonAjax(params);
});

var columns = [
    {
        data: "action",
        name: "action",
        orderable: false,
    },
    {
        data: "expense_type",
        name: "expense_type",
    },
    {
        data: "remarks",
        name: "remarks",
    },
    {
        data: "created_by_name",
        name: "created_by_name",
    },
    
];

var table = commonDatatable(
    "#expenseType_table",
    expenseTypeRoute.index,
    columns
);

$(document).on("click", "#addExpenseTypeEntry", function () {
    var params = $.extend({}, doAjax_params_default);
    params["url"] = expenseTypeRoute.create;
    params["requestType"] = `GET`;
    params["successCallbackFunction"] = function successCallbackFunction(
        result
    ) {
        $("#modeltitle").html("Add New ExpenseType");
        $("#createContent").html(result);
    };
    commonAjax(params);
});

$(document).on("click", ".deleteExpenseTypeEntry", function () {
    var did = $(this).attr("data-deleteexpenseTypeid");
    var url = expenseTypeRoute.delete;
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

$(document).on("click", ".editExpenseTypeEntry", function () {
    var editid = $(this).attr("data-editexpenseTypeid");
    var url = expenseTypeRoute.edit;
    url = url.replace(":editid", editid);

    var params = $.extend({}, doAjax_params_default);
    params["url"] = url;
    params["requestType"] = `GET`;
    params["successCallbackFunction"] = function successCallbackFunction(
        result
    ) {
        $("#modeltitle").html("Edit Event");
        $("#createContent").html(result);
    };
    commonAjax(params);
});

$(document).on("click", ".exportData", function () {
    var url = expenseTypeRoute.export;
    var data = {};

    exportData(url, data);
});
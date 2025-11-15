var columns = [
    {
        data: "action",
        name: "action",
        orderable: false,
    },
    {
        data: "supplier_name",
        name: "supplier_name",
    },
    {
        data: "contact_no_1",
        name: "contact_no_1",
    },
    {
        data: "contact_no_2",
        name: "contact_no_2",
    },
    {
        data: "email",
        name: "email",
    },
    {
        data: "address",
        name: "address",
    },
    {
        data: "remarks",
        name: "remarks",
    },
    {
        data: "supply_items",
        name: "supply_items",
    },
    {
        data: "created_by_name",
        name: "created_by_name",
    },
    
];

var table = commonDatatable(
    "#expenseSupplier_table",
    expenseSupplierRoute.index,
    columns
);

$(document).on("click", "#addExpenseSupplierEntry", function () {
    var params = $.extend({}, doAjax_params_default);
    params["url"] = expenseSupplierRoute.create;
    params["requestType"] = `GET`;
    params["successCallbackFunction"] = function successCallbackFunction(
        result
    ) {
        $("#modeltitle").html("Add New Supplier");
        $("#createContent").html(result);
    };
    commonAjax(params);
});

$(document).on("click", ".deleteExpenseSupplierEntry", function () {
    var did = $(this).attr("data-deleteexpenseSupplierid");
    var url = expenseSupplierRoute.delete;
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

$(document).on("click", ".editExpenseSupplierEntry", function () {
    var editid = $(this).attr("data-editexpenseSupplierid");
    var url = expenseSupplierRoute.edit;
    url = url.replace(":editid", editid);

    var params = $.extend({}, doAjax_params_default);
    params["url"] = url;
    params["requestType"] = `GET`;
    params["successCallbackFunction"] = function successCallbackFunction(
        result
    ) {
        $("#modeltitle").html("Edit Supplier");
        $("#createContent").html(result);
    };
    commonAjax(params);
});

$(document).on("click", ".exportData", function () {
    var url = expenseSupplierRoute.export;
    var data = {};

    exportData(url, data);
});

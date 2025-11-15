var columns = [
    {
        data: "action",
        name: "action",
        orderable: false,
    },
    {
        data: "school_name",
        name: "school_name",
    },
    {
        data: "subdomain",
        name: "subdomain",
    },
    {
        data: "address",
        name: "address",
    },
    {
        data: "created_at",
        name: "created_at",
    },
];

var table = commonDatatable(
    "#eRPSchools_table",
    eRPSchoolsRoute.index,
    columns
);

$(document).on("click", "#addERPSchoolsEntry", function () {
    var params = $.extend({}, doAjax_params_default);
    params["url"] = eRPSchoolsRoute.create;
    params["requestType"] = `GET`;
    params["successCallbackFunction"] = function successCallbackFunction(
        result
    ) {
        $("#modeltitle").html("Add New ERP Schools");
        $("#createContent").html(result);
    };
    commonAjax(params);
});

$(document).on("click", ".deleteERPSchoolsEntry", function () {
    var did = $(this).attr("data-deleteeRPSchoolsid");
    var url = eRPSchoolsRoute.delete;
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

$(document).ready(function () {
    $("body").delegate("#eRPSchools_date", "focusin", function () {
        $(this).datepicker({
            dateFormat: "yy-mm-dd",
            changeMonth: true,
            changeYear: false,
        });
    });
});

$(document).on("click", ".exportData", function () {
    var url = eRPSchoolsRoute.export;
    var data = {};

    exportData(url, data);
});

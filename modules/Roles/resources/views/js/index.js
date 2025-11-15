var columns = [
    {
        data: "action",
        name: "action",
        orderable: false,
    },
    {
        data: "name",
        name: "name",
    },
];

var table = commonDatatable(
    "#role_table",
    roleRoute.index,
    columns
);

$(document).on("click", ".deleteRoleEntry", function () {
    var roleid = $(this).attr("data-roleid");
    var url = roleRoute.delete;
    url = url.replace(":roleid", roleid);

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
    var url = roleRoute.export;
    var data = {};

    exportData(url, data);
});
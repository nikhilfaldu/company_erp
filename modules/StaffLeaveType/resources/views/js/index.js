var columns = [
    {
        data: "action",
        name: "action",
        orderable: false,
    },
    {
    data: 'Leave Name',
    name: 'Leave Name',
},
{
    data: 'Max Apply',
    name: 'Max Apply',
    defaultContent: 'Unlimited',
},
];

var table = commonDatatable('#leavetype_table', leaveTypeRoute.index, columns);


$(document).on("click", "#addLeaveTypeEntry", function () {
    var params = $.extend({}, doAjax_params_default);
    params["url"] = leaveTypeRoute.create;
    params["requestType"] = `GET`;
    params["successCallbackFunction"] = function successCallbackFunction(
        result
    ) {
        $("#modeltitle").html("Add New LeaveType");
        $("#createContent").html(result);
    };
    commonAjax(params);
});

$(document).on("click", ".deleteLeaveTypeEntry", function () {
    var did = $(this).attr("data-deleteleaveTypeid");
    var url = leaveTypeRoute.delete;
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

$(document).on("click", ".editLeaveTypeEntry", function () {
    var editdid = $(this).attr("data-editleaveTypeid");
    var url = leaveTypeRoute.edit;
    url = url.replace(":editdid", editdid);

    var params = $.extend({}, doAjax_params_default);
    params["url"] = url;
    params["requestType"] = `GET`;
    params["successCallbackFunction"] = function successCallbackFunction(
        result
    ) {
        $("#modeltitle").html("Edit LeaveType");
        $("#createContent").html(result);
    };
    commonAjax(params);
});


$(document).on("click", ".exportData", function () {
    var url = leaveTypeRoute.export;
    var data = {};

    exportData(url, data);
});
var columns = [
    {
        data: "action",
        name: "action",
        orderable: false,
    },
    {
        data: "job_title",
        name: "job_title",
    },
    {
        data: "description",
        name: "description",
    },
    {
        data: "created_by",
        name: "created_by",
    },
];

var table = commonDatatable(
    "#job_table",
    jobsRoute.index,
    columns
);

$(document).on("click", "#addjobEntry", function () {
    var params = $.extend({}, doAjax_params_default);
    params["url"] = jobsRoute.create;
    params["requestType"] = `GET`;
    params["successCallbackFunction"] = function successCallbackFunction(
        result
    ) {
        $("#modeltitle").html("Add New Job Details");
        $("#createContent").html(result);
    },
    commonAjax(params);
});

$(document).on("click", ".editJobEntry", function () {
    let editdid = $(this).attr("data-editJobid");
    let url = jobsRoute.edit;
    url = url.replace(":editdid", editdid);

    let params = $.extend({}, doAjax_params_default);
    params["url"] = url;
    params["requestType"] = `GET`;
    params["successCallbackFunction"] = function successCallbackFunction(
        result
    ) {
        $("#modeltitle").html("Edit Job");
        $("#createContent").html(result);
    };
    commonAjax(params);
});


$(document).on("click", ".deleteJobEntry", function () {
    var jobid = $(this).attr("data-jobid");
    var url = jobsRoute .delete;
    url = url.replace(":jobid", jobid);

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

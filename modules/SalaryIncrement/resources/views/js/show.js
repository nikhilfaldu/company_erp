var columns = [
    {
        data: "action",
        name: "action",
        orderable: false,
    },
    {
        data: "Salary",
        name: "Salary",
    },
    {
        data: "Effective Date",
        name: "Effective Date",
    },
    {
        data: "Description",
        name: "Description",
    },

    {
        data: "Created By",
        name: "Created By",
    },
];

var table = commonDatatable(
    "#Salary_increment_user_table",
    showsalaryIncrementRoute.index,
    columns
);

$(document).on("click", "#addnewSalaryIncrementEntry", function () {
    var params = $.extend({}, doAjax_params_default);
    params["url"] = showsalaryIncrementRoute.create;
    params["requestType"] = `GET`;
    params["successCallbackFunction"] = function successCallbackFunction(
        result
    ) {
        $("#modeltitle").html("Add New Salary Increment");
        $("#createContent").html(result);
        var urlPath = window.location.pathname;
        var urlParts = urlPath.split('/');
        var lastPart = urlParts[urlParts.length - 1];
        $("#foruserid").val(lastPart);
    };
    commonAjax(params);
});

$(document).ready(function () {
    $("body").delegate("#effective_date", "focusin", function () {
        $(this).datepicker({
            dateFormat: "yy-mm-dd",
            changeMonth: true,
            changeYear: true,
        });
    });
});

$(document).on("click", ".deleteSalaryIncrementEntry", function () {
    var deletesalaryincid = $(this).attr("data-deletesalaryincid");
    var url = showsalaryIncrementRoute.delete;
    url = url.replace(":deletesalaryincid", deletesalaryincid);

    var params = $.extend({}, doAjax_params_default);
    params["url"] = url;
    params["requestType"] = `DELETE`;
    params["successCallbackFunction"] = function successCallbackFunction(
        result
    ) {
        if (result.success) {
            toastr.success(result.success);
            table.draw();
        } else if (result.errors) {
            toastr.error(result.errors);
        }
    };
    var calert = function calert() {
        commonAjax(params);
    };
    commonAlert(calert);
});

$(document).on("click", ".editSalaryIncEntry", function () {
    var editid = $(this).attr("data-editsalaryIncid");
    var url = showsalaryIncrementRoute.edit;
    url = url.replace(":editid", editid);

    var params = $.extend({}, doAjax_params_default);
    params["url"] = url;
    params["requestType"] = `GET`;
    params["successCallbackFunction"] = function successCallbackFunction(
        result
    ) {
        $("#modeltitle").html("Edit Salary Increment");
        $("#createContent").html(result);
    };
    commonAjax(params);
});

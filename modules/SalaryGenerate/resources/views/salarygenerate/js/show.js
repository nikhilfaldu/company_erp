$("#salarygenerate_form").submit(function () {
    event.preventDefault();
    var form = $(this);
    if ($(this).valid()) {
        ajaxHandler(
            form,
            salaryGenerateShowRoute.store,
            "post",
            "#salarygenerate_form",
            "#generatesalary",
            "#newSalaryGenerate",
            "#User_Salary_Generate_table"
        );
        return false;
    }
});

$("#salary-month, #salary-year").change(function () {
    var params = $.extend({}, doAjax_params_default);
    params["url"] = salaryGenerateShowRoute.getleavecount;
    params["requestType"] = `GET`;
    params["data"] = {
        salarymonth: $("#salary-month").val(),
        salaryyear: $("#salary-year").val(),
        userid: $("#user_id").val(),
        leaveDays: $("#leave_days_lwp").val(),
    };
    params["successCallbackFunction"] = function successCallbackFunction(
        response
    ) {
        $("#leave_days_lwp").val(response.leave_days_lwp);
        $("#epf").val(response.epf);
        $("#lwp_deduction").val(response.deduction);

    };
    commonAjax(params);
});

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
    {
        data: "current_salary",
        name: "salary_increment.salary",
    },
    {
        data: "previos_month_status",
        name: "previos_month_status",
        orderable: false,
    },
];

var data = function (d) {
    (d.username = $("#filteruser").val()),
        (d.department = $("#department_select").val()),
        (d.status = $("#status").val());
};

var table = commonDatatable(
    "#Salary_Generate_table",
    salaryGenerateRoute.index,
    columns,
    data
);

function tablescroll() {
    $("html, body").animate(
        {
            scrollTop: $("#Salary_Generate_table").offset().top,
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
    $("#department_select").val("").trigger("change");
    $("#status").val("").trigger("change");
    tablescroll();
    table.draw();
});

$(document).on('click', '.exportData', function() {
    var url = salaryGenerateRoute.export;
    var data = {
        "username" : $('#filteruser').val(),
        "month" : $('#filtermonth').val(),
        "year" : $('#filteryear').val(),
        "department" : $('#department_select').val()
    };

    exportData(url, data)
});
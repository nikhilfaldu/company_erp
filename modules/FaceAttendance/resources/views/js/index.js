var columns = [
    {
        data: "action",
        name: "action",
        orderable: false,
    },
    {
        data: "user_name",
        name: "user_name",
    },
    {
        data: "time_in",
        name: "time_in",
        defaultContent: '-',
    },
    {
        data: "time_out",
        name: "time_out",
        defaultContent: '-',
    },
    {
        data: "total_hours",
        name: "total_hours",
        orderable: false,
        defaultContent: '-',
    },
];

var data = function (d) {
    (d.start_date = $("#start_date").val()),
        (d.end_date = $("#end_date").val()),
        (d.username = $("#filteruser").val()),
        (d.department = $("#department_select").val());
};

var table = commonDatatable(
    "#faceAttendance_table",
    faceAttendanceRoute.index,
    columns,
    data
);

function tablescroll() {
    $("html, body").animate(
        {
            scrollTop: $("#faceAttendance_table").offset().top,
        },
        1000
    );
}

$("#filterFaceAttendanceTable").on("click", function (event) {
    event.preventDefault();
    tablescroll();
    table.draw();
});

$("#filterreset").click(function () {
    event.preventDefault();
    $("#start_date").val("");
    $("#end_date").val("");
    $("#filteruser").val("").trigger("change");
    tablescroll();
    table.draw();
});

$('.attendance-datepicker').datepicker({
    format: 'yyyy-mm-dd', 
    autoclose: true,
    todayHighlight: true,
    endDate: new Date(),
}).datepicker('setDate', new Date());


$('#calculateForm').on('submit', function (e) {
    e.preventDefault();
    var calculateDate = $('#calculateDate').val();
    if (!calculateDate) {
        toastr.error('Please select a date.');
        return;
    }

    var params = $.extend({}, doAjax_params_default);
    params['url'] = faceAttendanceRoute.calculate;
    params['requestType'] = 'POST';
    params['data'] = $(this).serialize();
    params['successCallbackFunction'] = function (result) {
        if (result.success) {
            $('#calculateModal').modal('hide');
            let message = result.message + '<br><ul>';
            result.data.forEach(function (item) {
                message += `<li>${item.user_name}: ${item.action}</li>`;
            });
            message += '</ul>';
            toastr.success(message, 'Attendance Calculation', { timeOut: 10000 });
            table.draw();
        }
    };
    params['errorCallbackFunction'] = function (error) {
        toastr.error('Something went wrong!');
        $('.page-loader').hide();
    };
    commonAjax(params);
});

$(document).on("click", ".deleteAttendanceEntry", function () {
    var did = $(this).attr("data-faceAttendanceid");
    var url = faceAttendanceRoute.delete;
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
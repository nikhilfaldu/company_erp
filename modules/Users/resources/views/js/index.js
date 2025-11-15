// modules/Users/resources/views/js/index.js

var columns = [
    {
        data: "action",
        name: "action",
        orderable: false,
    },
    {
        data: "photo",
        name: "photo",
        orderable: false,
    },
    {
        data: "full_name",
        name: "full_name",
    },
    {
        data: "dept_name",
        name: "department.name",
    },
    {
        data: "mobile_number",
        name: "mobile_number",
    },
    {
        data: "email",
        name: "email",
    },
    {
        data: "staff_code",
        name: "staff_code",
    },
    {
        data: "role_name",
        name: "roles.name",
    },
    {
        data: "date_of_birth",
        name: "date_of_birth",
    },
    {
        data: "status",
        name: "status",
    },
];

var data = function (d) {
    d.username = $(".user-filter").val();
    d.department = $(".department-filter").val();
    d.status = $("#status").val();
};

var table = commonDatatable(
    "#user_table",
    usersRoute.index,
    columns,
    data
);

$(document).ready(function () {
    $('.datepicker').datepicker({
        format: 'yyyy-mm-dd',
        autoclose: true,
        todayHighlight: true
    });
});

function tablescroll() {
    $("html, body").animate(
        {
            scrollTop: $("#user_table").offset().top,
        },
        1000
    );
}

$(".filter-btn").on("click", function (event) {
    event.preventDefault();
    tablescroll();
    table.draw();
});

$("#filterreset").click(function () {
    event.preventDefault();
    $(".user-filter").val("").trigger("change");
    $(".department-filter").val("").trigger("change");
    $("#status").val("").trigger("change");
    tablescroll();
    table.draw();
});

$(document).on("click", ".deleteUserEntry", function () {
    var userid = $(this).attr("data-userid");
    var url = usersRoute.delete;
    url = url.replace(":userid", userid);

    var params = $.extend({}, doAjax_params_default);
    params["url"] = url;
    params["requestType"] = "DELETE";
    params["successCallbackFunction"] = function (result) {
        toastr.success(result.success);
        table.draw();
    };
    var calert = function () {
        commonAjax(params);
    };
    commonAlert(calert);
});

$(document).on("click", ".exportData", function () {
    var url = usersRoute.export;
    var data = {
        username: $(".user-filter").val(),
        department: $(".department-filter").val(),
        status: $("#status").val(),
    };

    exportData(url, data);
});


$(document).on("click", "#addNewUserEntry", function () {
    var params = $.extend({}, doAjax_params_default);
    params["url"] = usersRoute.create;
    params["requestType"] = `GET`;
    params["successCallbackFunction"] = function successCallbackFunction(
        result
    ) {
        $("#modeltitle").html("Add New User");
        $("#createContent").html(result);
    },
        commonAjax(params);
});

$(document).on("click", ".viewUserDetails", function () {
    let userId = $(this).data("userid");
    let url = usersRoute.userDetails;
    url = url.replace(":id", userId);

    $("#createContent").html('<p class="text-muted">Loading...</p>');
    $("#newUserEntry").modal("show");

    $.ajax({
        url: url,
        type: "GET",
        success: function (result) {
            $("#modeltitle").html("User Details");
            $("#createContent").html(result);
        },
        error: function (xhr) {
            toastr.error(xhr.responseJSON?.message || 'Failed to load user details.');
        }
    });
});


$(document).on("click", ".inactiveUserDetails", function () {
    let userId = $(this).data("userid");
    let userName = $(this).data("username");
    let url = inactiveUsersRoute.inactiveUserDetails;
    url = url.replace(":id", userId);

    let params = $.extend({}, doAjax_params_default);
    params["url"] = url;
    params["requestType"] = `GET`;
    params["successCallbackFunction"] = function successCallbackFunction(
        result
    ) {
        $("#modeltitle").html(userName + " - Inactive User Details");
        $("#createContent").html(result);
    };
    commonAjax(params);
});



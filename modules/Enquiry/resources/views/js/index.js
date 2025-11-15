let columns = [
    {
        data: "action",
        name: "action",
        orderable: false,
    },
    {
        data: "transfer_to",
        name: "transfer_to",
        orderable: false,
    },
    {
        data: "enquiry.created_at",
        name: "enquiry.created_at",
    },
    {
        data: "type",
        name: "type",
    },
    {
        data: "full_name",
        name: "full_name",
    },
    {
        data: "contact_number",
        name: "contact_number",
        defaultContent: "N/A",
    },
    {
        data: "school_name",
        name: "school_name",
        defaultContent: "N/A",
    },
    {
        data: "enquiry_for",
        name: "enquiry_for",
        defaultContent: "N/A",
    },
    {
        data: "email",
        name: "email",
        defaultContent: "N/A",
    },
    {
        data: "address",
        name: "address",
        defaultContent: "N/A",
    },
    {
        data: "comment",
        name: "comment",
        defaultContent: "N/A",
    },
];

let data = function (d) {
    d.start_date = $("#start_date").val();
    d.end_date = $("#end_date").val();
    d.status = $("#enq_status").val();
    d.enq_type = $("#enq_type").val();
};

let table = commonDatatable(
    "#enquiry_table",
    enquiryRoute.index,
    columns,
    data
);

function tablescroll() {
    $("html, body").animate(
        {
            scrollTop: $("#enquiry_table").offset().top,
        },
        1000
    );
}

$("#filter").on("click", function (event) {
    event.preventDefault();
    tablescroll();
    table.draw();
});

$("#filterreset").click(function (event) {
    event.preventDefault();
    $("#start_date").val("");
    $("#end_date").val("");
    $("#enq_type").val("").trigger("change");
    $("#enq_status").val(enquiryStatuses.OPEN).trigger("change");
    tablescroll();
    table.draw();
});

$(".nav-status").on("click", function (event) {
    event.preventDefault();
    $("#enq_status").val($(this).attr("data-value")).trigger("change");
    tablescroll();
    table.draw();
});

function updateStatusCounts() {
    let params = $.extend({}, doAjax_params_default);
    params["url"] = enquiryRoute.statusCounts;
    params["requestType"] = "GET";
    params["successCallbackFunction"] = function successCallbackFunction(response) {
        console.log("Status counts response:", response);
        $("#closed span").text(response.statusCounts[enquiryStatuses.CLOSED] || 0);
        $("#open span").text(response.statusCounts[enquiryStatuses.OPEN] || 0);
        $("#contacted span").text(response.statusCounts[enquiryStatuses.CONTACTED] || 0);
        $("#enrolled span").text(response.statusCounts[enquiryStatuses.ENROLLED] || 0);
    };
    params["errorCallbackFunction"] = function (xhr, status, error) {
        console.error("Status counts AJAX error:", status, error, xhr.responseText);
        toastr.error("Failed to update status counts: " + (xhr.responseJSON?.message || error));
    };
    commonAjax(params);
}

$(document).on("click", ".deleteEnquiry", function () {
    let enquiryID = $(this).attr("data-enquiryID");
    let url = enquiryRoute.delete;
    url = url.replace(":enquiryID", enquiryID);

    let params = $.extend({}, doAjax_params_default);
    params["url"] = url;
    params["requestType"] = "DELETE";
    params["successCallbackFunction"] = function successCallbackFunction(result) {
        toastr.success(result.success);
        table.draw();
        updateStatusCounts();
    };
    params["errorCallbackFunction"] = function (xhr, status, error) {
        console.error("Delete AJAX error:", status, error, xhr.responseText);
        toastr.error("Failed to delete enquiry: " + (xhr.responseJSON?.message || error));
    };
    commonAjax(params);
});

$(document).on("click", "#addEnquiryEntry", function () {
    let params = $.extend({}, doAjax_params_default);
    params["url"] = enquiryRoute.create;
    params["requestType"] = `GET`;
    params["successCallbackFunction"] = function successCallbackFunction(
        result
    ) {
        $("#modeltitle").html("Add New Enquiry");
        $("#createContent").html(result);
    };
    commonAjax(params);
});

$(document).on("click", ".editEnquiryEntry", function () {
    let editdid = $(this).attr("data-editEnquiryid");
    let url = enquiryRoute.edit;
    url = url.replace(":editdid", editdid);

    let params = $.extend({}, doAjax_params_default);
    params["url"] = url;
    params["requestType"] = `GET`;
    params["successCallbackFunction"] = function successCallbackFunction(
        result
    ) {
        $("#modeltitle").html("Edit Enquiry");
        $("#createContent").html(result);
        $("#department").trigger("change");
        setTimeout(function () {
            $("#classroom").val($("#classroom_val").val()).trigger("change");
        }, 1000);
    };
    commonAjax(params);
});

$(document).on("change", ".enquiry-status", function () {
    let editid = $(this).attr("data-statusEnquiryid");
    let newStatus = $(this).val();
    $("#enquiry_status").val(newStatus);

    let params = $.extend({}, doAjax_params_default);
    let url = enquiryRoute.statusupdate;
    url = url.replace(":editid", editid);
    params["requestType"] = "PATCH";
    params["url"] = url;
    params["data"] = {
        status: newStatus,
    };

    params["successCallbackFunction"] = function successCallbackFunction(result) {
        toastr.success(result.success);
        table.draw();
        updateStatusCounts();
    };
    params["errorCallbackFunction"] = function (xhr, status, error) {
        console.error("Status update AJAX error:", status, error, xhr.responseText);
        toastr.error("Failed to update status: " + (xhr.responseJSON?.message || error));
    };
    commonAjax(params);
});

$(document).ready(function () {
    $(".check-field").hide();
    $(".reference-field").hide();
    $("#payment_mode").change(function () {
        var selectedOption = $(this).val();
        if (selectedOption == "CHEQUE") {
            $(".check-field").show();
            $(".reference-field").hide();
        } else if (selectedOption == "ONLINE" || selectedOption == "GATEWAY") {
            $(".reference-field").show();
            $(".check-field").hide();
        } else {
            $(".check-field").hide();
            $(".reference-field").hide();
        }
    });

    $('.datepicker').datepicker({
        format: 'yyyy-mm-dd',
        autoclose: true,
        todayHighlight: true
    });

    // Initialize status counts on page load
    updateStatusCounts();

    // Ensure table is drawn on page load
    table.draw();
});

$(document).on("click", ".exportData", function () {
    var url = enquiryRoute.export;
    var data = {
        start_date: $("#start_date").val(),
        end_date: $("#end_date").val(),
        status: $("#enq_status").val(),
        department: $("#department_filter").val(),
        classroom: $("#classroom-filter").val(),
    };

    exportData(url, data);
});

function toggleFields() {
    const type = $("#type").val();

    $("#school-name-field").addClass("d-none");
    $("#class-name-field").addClass("d-none");
    $("#enquiry_for-field").addClass("d-none");

    if (type === "School") {
        $("#school-name-field").removeClass("d-none");
        $("#enquiry_for-field").removeClass("d-none");
    } else if (type === "Classes") {
        $("#class-name-field").removeClass("d-none");
        $("#enquiry_for-field").removeClass("d-none");
    }
}

toggleFields();

$(document).on("change", "#type", toggleFields);

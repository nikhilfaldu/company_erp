var columns = [
    {
        data: "action",
        name: "action",
        orderable: false,
    },
    {
        data: "name",
        name: "ranndass_enquiries.first_name",
    },
    {
        data: "email",
        name: "ranndass_enquiries.email",
    },
    {
        data: "phone",
        name: "ranndass_enquiries.phone",
    },
    {
        data: "school_name",
        name: "ranndass_enquiries.school_name",
    },
    {
        data: "students_strength",
        name: "ranndass_enquiries.students_strength",
    },
    {
        data: "city",
        name: "ranndass_enquiries.city",
    },
    {
        data: "about",
        name: "ranndass_enquiries.about",
    },
];

var table = commonDatatable(
    "#ranndassEnquiry_table",
    ranndassEnquiryRoute.index,
    columns
);

$(document).on("click", "#addRanndassEnquiryEntry", function () {
    var params = $.extend({}, doAjax_params_default);
    params["url"] = ranndassEnquiryRoute.create;
    params["requestType"] = "GET";
    params["successCallbackFunction"] = function successCallbackFunction(result) {
        $("#modeltitle").html("Add New Enquiry");
        $("#createContent").html(result);
        $("#newRanndassEnquiryEntry").modal("show");
        $("#createContent .select2").select2();
        var form = $("#createRanndassEnquiryForm");
        if (form.data("validator")) {
            form.data("validator").resetForm();
            form.find(".error").removeClass("error");
        }
    };
    params["errorCallbackFunction"] = function errorCallbackFunction(err) {
        toastr.error("Failed to load the form. Please try again.");
    };
    commonAjax(params);
});


$(document).on("click", ".editRanndassEnquiryEntry", function () {
    var editId = $(this).attr("data-editranndassEnquiryid");
    var url = ranndassEnquiryRoute.edit;
    url = url.replace(":editdid", editId);

    var params = $.extend({}, doAjax_params_default);
    params["url"] = url;
    params["requestType"] = "GET";
    params["successCallbackFunction"] = function successCallbackFunction(result) {
        $("#modeltitle").html("Edit Enquiry");
        $("#createContent").html(result);
        $("#newRanndassEnquiryEntry").modal("show");
        $("#createContent .select2").select2();
        var form = $("#updateRanndassEnquiryForm");
        if (form.data("validator")) {
            form.data("validator").resetForm();
            form.find(".error").removeClass("error");
        }
    };
    commonAjax(params);
});

$(document).on("click", ".deleteRanndassEnquiryEntry", function () {
    var did = $(this).attr("data-deleteranndassEnquiryid");
    var url = ranndassEnquiryRoute.delete;
    url = url.replace(":did", did);

    var params = $.extend({}, doAjax_params_default);
    params["url"] = url;
    params["requestType"] = "DELETE";
    params["successCallbackFunction"] = function successCallbackFunction(result) {
        toastr.success(result.success);
        table.draw();
    };
    var calert = function calert() {
        commonAjax(params);
    };
    commonAlert(calert);
});

$(document).on("click", ".exportData", function () {
    var url = ranndassEnquiryRoute.export;
    var data = {};
    exportData(url, data);
});

// Handle email sending
$(document).on("click", ".sendEmail", function () {
    var id = $(this).data("ranndassenquiryid");
    var email = $(this).data("email");
    var button = $(this);

    var params = $.extend({}, doAjax_params_default);
    params["url"] = ranndassEnquiryRoute.index + '/' + id + '/send-email';
    params["requestType"] = "POST";
    params["successCallbackFunction"] = function successCallbackFunction(result) {
        toastr.success(result.success);
        // Update the icon to green email check
        button.html('<i class="fa fa-envelope-open" style="color: green;"></i>');
        button.attr("title", "Email Sent");
    };
    commonAjax(params);
});
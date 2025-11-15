var columns = [
    {
        data: "action",
        name: "action",
        orderable: false,
    },
    {
        data: "invoice_date",
        name: "invoice_date",
    },
    {
        data: "state",
        name: "state",
        defaultContent: 'N/A',
    },
    {
        data: "gst_no",
        name: "gst_no",
        defaultContent: 'N/A',
    },
    {
        data: "pan_no",
        name: "pan_no",
        defaultContent: 'N/A',
    },
    {
        data: "student_qty",
        name: "student_qty",
        defaultContent: 'N/A',
    },
    {
        data: "rate",
        name: "rate",
        defaultContent: 'N/A',
    },
    {
        data: "discount",
        name: "discount",
        defaultContent: 'N/A',
    },
];

var table = commonDatatable(
    "#invoice_table",
    invoicesRoute.index + (schoolId ? '/' + schoolId : ''),
    columns,
);

$(document).on("click", "#addInvoiceEntry", function () {
    var params = $.extend({}, doAjax_params_default);
    params["url"] = invoicesRoute.create + (schoolId ? '/' + schoolId : '');
    
    params["requestType"] = `GET`;
    params["successCallbackFunction"] = function successCallbackFunction(result) {
        $("#modeltitle").html("Add Invoice Entry");
        $("#createContent").html(result);
        $("#newInvoiceEntry").modal('show'); 
    };
    commonAjax(params);
});

$(document).on("click", ".editInvoiceEntry", function () {
    var invoiceId = $(this).data('invoice-id');
    var url = invoicesRoute.edit.replace(':id', invoiceId);
    var params = $.extend({}, doAjax_params_default);
    params["url"] = url;
    params["requestType"] = "GET";
    params["successCallbackFunction"] = function successCallbackFunction(result) {
        $("#modeltitle").html("Edit Invoice Entry");
        $("#createContent").html(result);
        $("#newInvoiceEntry").modal('show');
    };
    commonAjax(params);
});

$(document).on("click", ".deleteERPSchoolsEntry", function () {
    var did = $(this).attr("data-deleteeRPSchoolsid");
    var url = invoicesRoute.delete;
    url = url.replace(":did", did);

    var params = $.extend({}, doAjax_params_default);
    params["url"] = url;
    params["requestType"] = `DELETE`;
    params["successCallbackFunction"] = function successCallbackFunction(result) {
        toastr.success(result.success);
        table.draw();
    };
    var calert = function calert() {
        commonAjax(params);
    };
    commonAlert(calert);
});

$(document).ready(function () {
    $("body").delegate("#eRPSchools_date", "focusin", function () {
        $(this).datepicker({
            dateFormat: "yy-mm-dd",
            changeMonth: true,
            changeYear: false,
        });
    });
});

$(document).on("click", ".exportData", function () {
    var url = invoicesRoute.export;
    var data = {};

    exportData(url, data);
});


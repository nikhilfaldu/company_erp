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
        data: "company_name",
        name: "company_name",
        defaultContent: 'N/A',

    },
    {
        data: "company_address",
        name: "company_address",
        defaultContent: 'N/A',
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
];

var table = commonDatatable(
    "#invoice_table",
    companyInvoicesRoute.index,
    columns,
);

$(document).on("click", "#addInvoiceEntry", function () {
    var params = $.extend({}, doAjax_params_default);
    params["url"] = companyInvoicesRoute.create;
    params["requestType"] = `GET`;
    params["successCallbackFunction"] = function successCallbackFunction(result) {
        $("#modeltitle").html("Add Company Invoice Entry");
        $("#createContent").html(result);
        $("#newInvoiceEntry").modal('show');
    };
    commonAjax(params);
});

$(document).on("click", ".editInvoiceEntry", function () {
    var invoiceId = $(this).data('invoice-id');
    var url = companyInvoicesRoute.edit.replace(":id", invoiceId);
    var params = $.extend({}, doAjax_params_default);
    params["url"] = url;
    params["requestType"] = "GET";
    params["successCallbackFunction"] = function successCallbackFunction(result) {
        $("#modeltitle").html("Edit Company Invoice Entry");
        $("#createContent").html(result);
        $("#newInvoiceEntry").modal('show');
    };
    commonAjax(params);
});

$(document).on("click", ".deleteCompanyInvoiceEntry", function () {
    var did = $(this).attr("data-deleteCompanyInvoiceid");
    var url = companyInvoicesRoute.delete;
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
    var url = companyInvoicesRoute.export;
    var data = {};

    exportData(url, data);
});

$(document).on('change', '.rate_type_select', function () {
    const selectedType = $(this).val();
    const row = $(this).closest('tr');
    const rateWithGST = row.find('.rate_with_gst');
    const rateWithoutGST = row.find('.rate_without_gst');

    if (selectedType === 'with_gst') {
        rateWithGST.removeClass('d-none');
        rateWithoutGST.addClass('d-none').val('');
    } else if (selectedType === 'without_gst') {
        rateWithoutGST.removeClass('d-none');
        rateWithGST.addClass('d-none').val('');
    } else {
        rateWithGST.addClass('d-none').val('');
        rateWithoutGST.addClass('d-none').val('');
    }
});

$(document).ready(function () {
    $(document).on('click', '.add-row', function () {
        let hsnOptionsHtml = '<option value="">Select HSN/SAC Code</option>';
        $.each(hsnOptions, function (key, value) {
            hsnOptionsHtml += `<option value="${key}">${value}</option>`;
        });
        var newRow = `
            <tr class="new-row">
                <td>
                    <select name="rate_type[]" class="form-control rate_type_select">
                        <option value="" selected disabled>Select</option>
                        <option value="with_gst">With GST</option>
                        <option value="without_gst">Without GST</option>
                    </select>
                </td>
                <td>
                    <input type="number" name="rate_without_gst[]" class="form-control rate_without_gst d-none" step="0.01" placeholder="Without GST Rate">
                    <input type="number" name="rate_with_gst[]" class="form-control rate_with_gst d-none" step="0.01" placeholder="With GST Rate">
                </td>
                <td>
                    <input type="number" name="discount[]" class="form-control" step="0.01" placeholder="Enter Discount">
                </td>
                <td>
                    <select name="hsn_sac_description[]" class="form-control">
                        ${hsnOptionsHtml}
                    </select>
                </td>
                <td>
                    <input type="number" name="quantity[]" class="form-control" placeholder="Qty">
                </td>
                <td>
                    <button type="button" class="btn btn-danger remove-row">
                        <i class="fa fa-trash text-white"></i>
                    </button>
                </td>
            </tr>
        `;
        $('#invoice_items_body').append(newRow);
    });

    $(document).on('click', '.remove-row', function () {
        const totalRows = $('#invoice_items_body tr').length;
        if (totalRows > 1) {
            $(this).closest('tr').remove();
        } else {
            alert('At least one row is required.');
        }
    });

    $(document).on('change', '.rate_type_select', function () {
        const selectedType = $(this).val();
        const row = $(this).closest('tr');
        const rateWithGST = row.find('.rate_with_gst');
        const rateWithoutGST = row.find('.rate_without_gst');

        if (selectedType === 'with_gst') {
            rateWithGST.removeClass('d-none');
            rateWithoutGST.addClass('d-none').val('');
        } else if (selectedType === 'without_gst') {
            rateWithoutGST.removeClass('d-none');
            rateWithGST.addClass('d-none').val('');
        } else {
            rateWithGST.addClass('d-none').val('');
            rateWithoutGST.addClass('d-none').val('');
        }
    });

    $(document).on("click", ".deleteInvoiceAmountEntry", function () {
        var did = $(this).attr("data-deleteeventid");
        var url = companyInvoiceAmountRoute.delete;
        url = url.replace(":did", did);

        var params = $.extend({}, doAjax_params_default);
        params["url"] = url;
        params["requestType"] = "DELETE";
        params["successCallbackFunction"] = function successCallbackFunction(result) {
            toastr.success(result.success);
            $("#row_" + did).fadeOut(500, function () {
                $(this).remove();
            });
        };
        var calert = function calert() {
            commonAjax(params);
        };
        commonAlert(calert);
    });
});

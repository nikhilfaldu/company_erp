var columns = [
    {
        data: "action",
        name: "action",
        orderable: false,
    },
    {
        data: "expense_type_name",
        name: "expense_type.expense_type",
    },
    {
        data: "supplier_name",
        name: "expense_supplier.supplier_name",
    },
    {
        data: "invoice_no",
        name: "invoice_no",
    },
    {
        data: "payment_date",
        name: "payment_date",
    },
    {
        data: "credit_amount",
        name: "credit_amount",
    },
    {
        data: "debit_amount",
        name: "debit_amount",
    },
    {
        data: "description",
        name: "description",
    },
    {
        data: "created_by_name",
        name: "created_by_name",
    },
    {
        data: "payment_mode",
        name: "payment_mode",
    },
];

let data = function(d) {
    d.start_date = $("#start_date").val();
    d.end_date = $("#end_date").val();
    d.expense_type = $("#expense_type_filter").val();
    d.supplier_id = $("#supplier_id_filter").val();
}

function callBack(res) {
    $('.totalcredit').text(res.total_credit_amount);
    $('.totaldebit').text(res.total_debit_amount);
}

var table = commonDatatable(
    "#expense_table",
    expenseRoute.index,
    columns,
    data,
    callBack
);

$("#filter").on("click", function (event) {
    event.preventDefault();
    tablescroll();
    table.draw();
});

function tablescroll() {
    $("html, body").animate(
        {
            scrollTop: $("#expense_table").offset().top,
        },
        1000
    );
}

$("#filterreset").click(function () {
    event.preventDefault();
    $("#start_date").val("");
    $("#end_date").val("");
    $("#expense_type_filter").val("").trigger("change");
    $("#supplier_id_filter").val("").trigger("change"),
    tablescroll();
    table.draw();
});

$(document).on("click", ".addExpenseEntry", function () {
    let type = $(this).attr("data-type");
    var params = $.extend({}, doAjax_params_default);
    params["url"] = expenseRoute.create;
    params["requestType"] = `GET`;
    params["successCallbackFunction"] = function successCallbackFunction(
        result
    ) {
        $("#createContent").html(result);

        $("#modeltitle").html("Add New " + `${type}`);
        $('.select2field').select2();
        if (type == "Debit") {
            $('#credit-field').hide();
            $('#credit_amount').val(0);
        } else {
            $('#debit-field').hide();
            $('#debit_amount').val(0);
        }
    };
    commonAjax(params);
});

$(document).on("click", ".deleteExpenseEntry", function () {
    var did = $(this).attr("data-deleteexpenseid");
    var url = expenseRoute.delete;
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

$(document).on("click", ".editExpenseEntry", function () {
    var editid = $(this).attr("data-editexpenseid");
    var url = expenseRoute.edit;
    url = url.replace(":editid", editid);

    var params = $.extend({}, doAjax_params_default);
    params["url"] = url;
    params["requestType"] = `GET`;
    params["successCallbackFunction"] = function successCallbackFunction(
        result
    ) {
        $("#modeltitle").html("Edit Expense");
        $("#createContent").html(result);
        $('.select2field').select2();
    };
    commonAjax(params);
});

$(document).on("click", ".expenseInvoice", function () {
    var id = $(this).attr("data-expenseid");
    var url = expenseRoute.invoice;
    url = url.replace(":id", id);

    var params = $.extend({}, doAjax_params_default);
    params["url"] = url;
    params["requestType"] = `GET`;
    params["successCallbackFunction"] = function successCallbackFunction(
        result
    ) {
        $("#modeltitle").html("Attachments");
        $("#createContent").html(result);
        $('.select2field').select2();
    };
    commonAjax(params);
});

$(document).on("click", ".exportData", function () {
    var url = expenseRoute.export;
    var data = {
        start_date : $("#start_date").val(),
        end_date : $("#end_date").val(),
        expense_type : $("#expense_type_filter").val(),
        supplier_id : $("#supplier_id_filter").val(),
    };

    exportData(url, data);
});

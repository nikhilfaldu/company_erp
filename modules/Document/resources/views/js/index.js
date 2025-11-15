var columns = [
    {
        data: "action",
        name: "action",
        orderable: false,
        searchable: false
    },
    {
        data: "user_name",
        name: "user_name",
        defaultContent: 'N/A'
    },
    {
        data: "document_name",
        name: "document_name",
        defaultContent: 'N/A'
    },
    {
        data: "file",
        name: "file",
        defaultContent: 'N/A'
    },
    {
        data: "category",
        name: "category",
        defaultContent: 'N/A',
        searchable: false
    },
    {
        data: "description",
        name: "description",
        defaultContent: 'N/A'
    },
    {
        data: "created_by",
        name: "created_by",
        defaultContent: 'N/A'
    }
];

var data = function (d) {
    (d.username = $(".user-filter").val()),
        (d.status = $("#status").val());
};

$(".filter-btn").on("click", function (event) {
    event.preventDefault();
    tablescroll();
    table.draw();
});

$("#filterreset").click(function () {
    event.preventDefault();
    $(".user-filter").val("").trigger("change");
    $("#status").val("").trigger("change");
    tablescroll();
    table.draw();
});

var table = commonDatatable("#document_table", documentsRoute.index, columns, data);

function tablescroll() {
    $("html, body").animate(
        {
            scrollTop: $("#document_table").offset().top,
        },
        1000
    );
}

$(document).on("click", ".deleteDocumentEntry", function () {
    var documentid = $(this).attr("data-documentid");
    var baseUrl = documentsRoute.delete;
    var url = baseUrl.replace(":documentid", documentid);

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

$(document).on("click", "#addDocumentEntry", function () {
    var params = $.extend({}, doAjax_params_default);
    params["url"] = documentsRoute.create;
    params["requestType"] = "GET";
    params["successCallbackFunction"] = function successCallbackFunction(result) {
        $("#modeltitle").html("Add New Document");
        $("#createContent").html(result);
    };
    commonAjax(params);
});

$(document).on("click", ".viewDocumentEntry", function () {
    var documentid = $(this).attr("data-documentid");
    var url = documentsRoute.view.replace(":documentid", documentid);
    window.open(url, "_blank");
});

$(document).on("click", ".downloadDocumentEntry", function () {
    var documentid = $(this).attr("data-documentid");
    var url = documentsRoute.download.replace(":documentid", documentid);
    window.location.href = url;
});
$("#createeRenewals_form").submit(function() {
    event.preventDefault();
    var form = $(this);
    if ($(this).valid()) {
        ajaxHandler(form, renewalsRoute.storeRenewals, 'post', 
        '#createeRenewals_form', '#saveRenewals', '#newRenewals', 'leavebalance_table');
        $('#renewals').load(window.location.href + ' #renewals > *');
    }
});

$(document).on("click", ".deleteERPRenewsEntry", function() {
    var did = $(this).attr("data-deleteERPRenewalsid");
    var url = renewalsRoute.deleteRenewals.replace(":did", did);
    var params = $.extend({}, doAjax_params_default);
    params["url"] = url;
    params["requestType"] = "DELETE";
    params["successCallbackFunction"] = function(result) {
        toastr.success(result.success);
        $('#renewals').load(window.location.href + ' #renewals > *');
    };
    params["errorCallbackFunction"] = function(xhr) {
        toastr.error("Delete failed: " + (xhr.responseJSON.error || "Unknown error"));
    };

    var calert = function() {
        commonAjax(params);
    };
    commonAlert(calert);
});

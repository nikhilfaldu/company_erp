// resources/js/page-level-js/users/users.js

$(document).ready(function () {
    let isSubmitting = false;

    function ajaxHandler(form, url, method, formId, submitBtnId, isFileUpload = false) {
        let activeTab = {
            '#aboutForm': '#about',
            '#contactDetailsForm': '#contact',
            '#educationDetailsForm': '#educational',
            '#professionalDetailsForm': '#professional',
            '#salaryDetailsForm': '#salary',
            '#epfDetailsForm': '#epf',
            '#createusersShifts_form': '#shifttimings'
        }[formId] || '#personal';

        var params = $.extend({}, doAjax_params_default);
        params["url"] = url;
        params["requestType"] = method;

        if (isFileUpload) {
            params["data"] = new FormData(form[0]);
            params["processData"] = false;
            params["contentType"] = false;
        } else {
            params["data"] = form.serialize();
        }

        params["successCallbackFunction"] = function (result) {
            console.log(result)
            if (result.success) {
                toastr.success(result.success);
                setTimeout(() => {
                    window.location.href = window.location.pathname + activeTab;
                }, 1000);
            }
            else {
                toastr.error(result.error || 'Something went wrong!');
            }
        };

        params["errorCallbackFunction"] = function (xhr) {
            console.log('AJAX error:', xhr);
            toastr.error(xhr.status === 422 ? Object.values(xhr.responseJSON.errors)[0][0] : 'Something went wrong!');
        };

        commonAjax(params);
    }

    let hash = window.location.hash;
    if (hash) $('.nav-tabs a[href="' + hash + '"]').tab('show');

    $("#personalDetailsForm").submit(function (event) {
        event.preventDefault();
        console.log('personalDetailsForm submit triggered');
        var form = $(this);
        if (form.valid() && !isSubmitting) {
            isSubmitting = true;
            ajaxHandler(form, form.attr('action'), 'PUT', '#personalDetailsForm', '#updatePersonalDetails');
            setTimeout(() => isSubmitting = false, 1000);
        }
        return false;
    });


    $("#aboutForm").submit(function (e) {
        e.preventDefault();
        if ($(this).valid() && !isSubmitting) {
            console.log($(this).attr('action'));

            isSubmitting = true;
            ajaxHandler($(this), $(this).attr('action'), 'PUT', '#aboutForm', '#updateAbout');
            setTimeout(() => isSubmitting = false, 1000);
        }
        return false;
    });

    $("#contactDetailsForm").submit(function (e) {
        e.preventDefault();
        if ($(this).valid() && !isSubmitting) {
            isSubmitting = true;
            ajaxHandler($(this), $(this).attr('action'), 'PUT', '#contactDetailsForm', '#updateContactDetails');
            setTimeout(() => isSubmitting = false, 1000);
        }
        return false;
    });

    $("#educationDetailsForm").submit(function (e) {
        e.preventDefault();
        if ($(this).valid() && !isSubmitting) {
            isSubmitting = true;
            ajaxHandler($(this), $(this).attr('action'), 'PUT', '#educationDetailsForm', '#updateEducationalDetails');
            setTimeout(() => isSubmitting = false, 1000);
            $('#educational').load(window.location.href + ' #educational > *');
        }
        return false;
    });

    $("#professionalDetailsForm").submit(function (e) {
        e.preventDefault();
        if ($(this).valid() && !isSubmitting) {
            isSubmitting = true;
            ajaxHandler($(this), $(this).attr('action'), 'PUT', '#professionalDetailsForm', '#updateProfessionalDetails');
            setTimeout(() => isSubmitting = false, 1000);
        }
        return false;
    });

    $("#salaryDetailsForm").submit(function (e) {
        e.preventDefault();
        if ($(this).valid() && !isSubmitting) {
            isSubmitting = true;
            ajaxHandler($(this), $(this).attr('action'), 'PUT', '#salaryDetailsForm', '#updateSalaryDetails');
            setTimeout(() => isSubmitting = false, 1000);
        }
        return false;
    });

    $("#epfDetailsForm").submit(function (e) {
        e.preventDefault();
        if ($(this).valid() && !isSubmitting) {
            isSubmitting = true;
            ajaxHandler($(this), $(this).attr('action'), 'PUT', '#epfDetailsForm', '#updateEPFDetails');
            setTimeout(() => isSubmitting = false, 1000);
        }
        return false;
    });

    $("#createusersShifts_form").submit(function (e) {
        e.preventDefault();
        if ($(this).valid() && !isSubmitting) {
            isSubmitting = true;
            ajaxHandler($(this), $(this).attr('action'), 'POST', '#createusersShifts_form', '#saveShifts');
            setTimeout(() => isSubmitting = false, 1000);
        }
        return false;
    });
});
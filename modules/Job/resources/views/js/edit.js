$("#editjobs_form").submit(function() {
    event.preventDefault();
    var form = $(this)[0];
    if($(this).valid()) {
        ajaxHandler(form, 
            editjobRoute.update, 
            'PATCH', 
            '#editjobs_form', 
            '#savejobs',
            '#newJobEntry',
            '#job_table');
        return false; 
    }
});

// initializeCKEditor($(".editor")[0]);
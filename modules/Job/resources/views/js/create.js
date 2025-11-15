$("#createjobs_form").submit(function() {
    event.preventDefault();
    var form = $(this)[0];
    if($(this).valid()) {
        ajaxHandlercircular(form, 
            jobsRoute.store, 
            'post', 
            '#createjobs_form', 
            '#savejobs',
            '#newJobEntry',
            '#job_table');
        return false; 
    }
});

// initializeCKEditor($(".editor")[0]);
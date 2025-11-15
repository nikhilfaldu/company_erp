$("#createenquiry_form").submit(function() {
    event.preventDefault();
    let form = $(this)[0];
    if ($(this).valid()) {
        ajaxHandler(form,
            enquiryCreateRoute.store,
            'post',
            '#createenquiry_form',
            '#saveenquiry',
            '#newEnquiryEntry',
            '#enquiry_table'
        );
        return false;
    }
});

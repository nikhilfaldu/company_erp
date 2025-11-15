$("#editenquiry_form").submit(function() {
    event.preventDefault();
    let form = $(this)[0];
    if ($(this).valid()) {
        ajaxHandler(form,
            enquiryEditRoute.update,
            'PATCH',
            '#editenquiry_form',
            '#saveenquiry',
            '#newEnquiryEntry',
            '#enquiry_table'
        );
        return false;
    }
});

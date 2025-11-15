$("#updateRanndassEnquiryForm").submit(function (event) {
    event.preventDefault();
    var form = $(this);
    if ($(this).valid()) {
        ajaxHandler(
            form,
            ranndassEnquiryUpdateRoute, 
            'PUT',
            '#updateRanndassEnquiryForm',
            '#saveRanndassEnquiry',
            '#newRanndassEnquiryEntry',
            '#ranndassEnquiry_table'
        );
        return false;
    }
});
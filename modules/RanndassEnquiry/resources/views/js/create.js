$("#createRanndassEnquiryForm").submit(function (event) {
    event.preventDefault();
    var form = $(this);
    if ($(this).valid()) {
        ajaxHandler(
            form,
            ranndassEnquiryStoreRoute, 
            'POST',
            '#createRanndassEnquiryForm',
            '#saveRanndassEnquiry',
            '#newRanndassEnquiryEntry',
            '#ranndassEnquiry_table'
        );
        return false;
    }
});
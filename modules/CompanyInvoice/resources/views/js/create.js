$("#createinvoice_form").submit(function(event) {
    event.preventDefault();
    var form = $(this);
    if ($(this).valid()) {
        ajaxHandler(form, companyInvoicesRoute.store, 'post', '#createinvoice_form', '#saveinvoice', '#newInvoiceEntry', '#invoice_table');
        return false;
    }
});
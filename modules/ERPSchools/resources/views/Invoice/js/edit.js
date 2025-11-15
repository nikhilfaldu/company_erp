$("#editinvoice_form").submit(function(event) {
    event.preventDefault();
    var form = $(this);
    if ($(this).valid()) {
        ajaxHandler(form, invoiceRoute.update, 'patch', '#editinvoice_form', '#saveinvoice', '#newInvoiceEntry', '#invoice_table');
        return false;
    }
});     
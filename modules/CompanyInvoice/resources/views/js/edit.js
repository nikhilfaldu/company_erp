$(document).ready(function () {
    $("#editinvoice_form").submit(function(event) {
        event.preventDefault();
        var form = $(this);

        if ($(this).valid()) {
            var allRowsNewOrEmpty = true;
            $('#invoice_items_body tr').each(function() {
                var amountId = $(this).find('input[name="amount_ids[]"]').val();
                var rateType = $(this).find('.rate_type_select').val();
                var hsn = $(this).find('select[name="hsn_sac_description[]"]').val();
                var quantity = $(this).find('input[name="quantity[]"]').val();
                var rateWithGST = $(this).find('input[name="rate_with_gst[]"]').val();
                var rateWithoutGST = $(this).find('input[name="rate_without_gst[]"]').val();
                var discount = $(this).find('input[name="discount[]"]').val();

                if (amountId) {
                    allRowsNewOrEmpty = false;
                    return false; 
                }

                if (rateType || hsn || quantity || rateWithGST || rateWithoutGST || discount) {
                    allRowsNewOrEmpty = false;
                    return false;
                }
            });

            var route = allRowsNewOrEmpty ? companyInvoiceRoute.store : companyInvoiceRoute.update;
            var method = allRowsNewOrEmpty ? 'post' : 'patch';

            ajaxHandler(form, route, method, '#editinvoice_form', '#saveinvoice', '#newInvoiceEntry', '#invoice_table');
        }

        return false;
    });
});
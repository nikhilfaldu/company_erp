$("#createexpenseType_form").submit(function() {
    event.preventDefault();
    var form = $(this);
    if($(this).valid()) {
        ajaxHandler(form, createexpenseTypeRoute.store, 'post', '#createexpenseType_form', '#saveexpenseType','#newExpenseTypeEntry','#expenseType_table');
        return false; 
    }
});
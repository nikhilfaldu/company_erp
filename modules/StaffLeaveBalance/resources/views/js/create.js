$("#createleavebalance_form").submit(function () {
    event.preventDefault();
    var form = $(this);
    if ($(this).valid()) {
        ajaxHandler(form, createLeaveBalanceRoute.store, 'post', '#createleavebalance_form', '#saveleavebalance', '#newleavebalanceEntry', '#leavebalance_table');
        return false;
    }
});
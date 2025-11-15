$("#editleavebalance_form").submit(function() {
    event.preventDefault();
    var form = $(this);
    if($(this).valid()) {
        var url = editLeaveBalanceRoute.update;
        ajaxHandler(form, url, 'PATCH', '#editleavebalance_form', '#saveleavebalance', '#newleavebalanceEntry','#leavebalance_table');
        return false;
    }
});
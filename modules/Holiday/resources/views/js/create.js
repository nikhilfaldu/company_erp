$("#createholiday_form").submit(function() {
    event.preventDefault();
    var form = $(this);
    if($(this).valid()) {
        ajaxHandler(form, createholidayRoute.store, 'post', '#createholiday_form', '#saveholiday','#newHolidayEntry','#holiday_table');
        return false; 
    }
});
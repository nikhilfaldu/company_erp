$("#createsalaryincrement_form").submit(function() {
    event.preventDefault();
    var form = $(this);
    if($(this).valid()) {
        ajaxHandler(form, createsalaryIncrementRoute.store, 'post', '#createsalaryincrement_form', '#saveincrement','#newSalaryIncrementEntry','#Salary_increment_user_table');
        return false; 
    }
});
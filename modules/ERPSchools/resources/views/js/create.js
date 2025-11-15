$("#createerpschools_form").submit(function() {
    event.preventDefault();
    var form = $(this);
    if($(this).valid()) {
        ajaxHandler(form, eRPSchoolsRoute.store, 'post', '#createerpschools_form', '#saveerpschools','#newERPSchoolsEntry','#eRPSchools_table');
        return false; 
    }
});
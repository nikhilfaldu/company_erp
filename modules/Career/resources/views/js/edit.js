$("#editcareer_form").submit(function() {
    event.preventDefault();
    let form = $(this)[0];
    if ($(this).valid()) {
        ajaxHandler(form,
            careerEditRoute.update,
            'PATCH',
            '#editcareer_form',
            '#savecareer',
            '#newCareerEntry',
            '#career_table'
        );
        return false;
    }
});
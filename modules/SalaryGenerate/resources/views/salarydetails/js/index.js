$(document).ready(function() {
    $(document).on('click', '.pagination a', function(event) {
        $('li').removeClass('active');
        $(this).parent('li').addClass('active');
        event.preventDefault();
        var myurl = $(this).attr('href');
        var page = $(this).attr('href').split('page=')[1];
        getData(page);
    });
});


function getData(page) {
    var filters = "month=" + $('#filtermonth').val() + "&year=" + $('#filteryear').val() + "&username=" + $('#filteruser').val() + "&department=" + $('#department_select').val();
    $.ajax({
            url: '?page=' + page + "&" + filters,
            type: "get",
            datatype: "html",
        })
        .done(function(data) {
            $("#item-lists").empty().html(data);
        })
        .fail(function(jqXHR, ajaxOptions, thrownError) {
            alert('No response from server');
        });
}

function tablescroll() {
    $('html, body').animate({
        scrollTop: $("#salary_add_table").offset().top
    }, 1000, );
}

$("#filtersalarytable").on('click', function(event) {
    event.preventDefault();
    getData(1);
    tablescroll();
});

$('#filterreset').click(function() {
    event.preventDefault();
    $("#filtermonth").val("").trigger('change');
    $("#filteryear").val("").trigger('change');
    $("#department_select").val("").trigger('change');
    $("#filteruser").val("").trigger('change');

    tablescroll();
    getData(1);
});

$(document).on('click', '.exportData', function() {
    var url = salarydetailsRoute.export;
    var data = {
        "username" : $('#filteruser').val(),
        "month" : $('#filtermonth').val(),
        "year" : $('#filteryear').val(),
        "department" : $('#department_select').val()
    };

    exportData(url, data)
});
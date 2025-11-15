var today = moment().format("YYYY-MM-DD");
var nextSevenDays = moment().add(6, "days").format("YYYY-MM-DD");

$(document).on("click", ".editleavebalanceEntry", function () {
    $("#createleavebalance_form #user_select")
        .val($("#filteruser").val())
        .trigger("change");
    $("#mySelect option:not(:selected)").prop("disabled", true);
});

$("#leavebalance-tab").on("click", function () {
    var newModalId = "newleavebalanceEntry"; // New ID for the modal
    $(".modal").attr("id", newModalId);
    datatable.draw();
});

$("#salaryinc-tab").on("click", function () {
    var newModalId = "newSalaryIncrementEntry"; // New ID for the modal
    $(".modal").attr("id", newModalId);
});

$("#attendance-tab").on("click", function () {
    var newModalId = "newAttendanceEntry"; // New ID for the modal
    $(".modal").attr("id", newModalId);
});

$("#addleavebalanceEntry").on("click", function () {
    setTimeout(function(){
        $('#user_select').val($("#filteruser").val()).trigger('change');
        $('#user_select option:not(:selected)').prop('disabled', true);
    },1000)
});
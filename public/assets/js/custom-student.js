$(document).on("change", "#department", function () {
    let params = $.extend({}, doAjax_params_default);
    console.log(window.location.origin)
    params["url"] = window.location.origin + checkHost() + '/ajax/classroom';
    params["requestType"] = `GET`;
    params["data"] = {
        department: $(this).val(),
    };
    params["successCallbackFunction"] = function successCallbackFunction(
        response
    ) {
        let select = $(".classroom-data");
        select.empty();
        select.append($('<option value="">Select Classroom</option>'));
        $.each(response.classlist, function (index, value) {
            select.append(
                $(
                    '<option value="' +
                        value.id +
                        '">' +
                        value.class_name +
                        "</option>"
                )
            );
        });
    };
    commonAjax(params);
});

$("body").delegate(".timepicker", "focusin", function () {
    $(this).datetimepicker({
        timeFormat: "h:mm p",
    });
});

$(".timepicker").datetimepicker({
    timeFormat: "h:mm p",
});


$(document).on("change", "#classroom-filter", function () {
    let params = $.extend({}, doAjax_params_default);
    params["url"] = window.location.origin + checkHost() + '/get-students-by-classroom';
    params["requestType"] = `GET`;
    params["data"] = {
        classroom_id: $(this).val(),
        department_id: $("#department").val(),
    };
    params["successCallbackFunction"] = function successCallbackFunction(
        response
    ) {
        let select = $(".student-data");
        select.empty();
        select.append($('<option value="">Select Student</option>'));
        $.each(response.students, function (index, value) {
            select.append(
                $(
                    '<option value="' +
                        value.id +
                        '">' +
                        value.first_name + " " + value.last_name +
                        "</option>"
                )
            );
        });
    };
    commonAjax(params);
});

$(document).on("change", "#student_waypoint", function () {

    if($(this).val()) {
        let params = $.extend({}, doAjax_params_default);
        params['url'] = window.location.origin + checkHost() + "/routes/" + $(this).val();
        params['requestType'] = `GET`;
        params['successCallbackFunction'] = function successCallbackFunction(response) {
            let select = $('.route-data');
                select.empty();
                select.append($('<option value="">Select Routes</option>'));
                $.each(response.routes, function(index, value) {
                    select.append(
                        $('<option value="' + value.id + '">' + value.route_name + '</option>')
                    );
                });
        }
        commonAjax(params);
    }
});

$(document).on("change", "#student_route", function () {
    if ($(this).val()) {
        let params = $.extend({}, doAjax_params_default);
        params['url'] = window.location.origin + checkHost() + "/route_details/" + $(this).val();
        params['requestType'] = `GET`;
        params['successCallbackFunction'] = function successCallbackFunction(response) {
            if (response) {
                let html = `
                    <div class="card p-3 mt-3">
                        <p><strong>Route Name:</strong> ${response.routedetails.route_name}</p>
                        <p><strong>Route No:</strong> ${response.routedetails.route_no}</p>
                        <p><strong>Vehicle Name:</strong> ${response.routedetails.vehicle_name}</p>
                        <p><strong>Vehicle Capacity:</strong> ${response.routedetails.capacity}</p>
                        <p><strong>Student Allocated:</strong> ${response.routedetails.student_count}</p>
                        <p><strong>Pickup Time:</strong> ${response.routedetails.pickup_shift_start_time} - ${response.routedetails.pickup_shift_end_time}</p>
                        <p><strong>Drop Time:</strong> ${response.routedetails.drop_shift_start_time} - ${response.routedetails.drop_shift_end_time}</p>
                    </div>
                `;

                $("#routeDetails").html(html);
                $("#student_allocated").val(response.routedetails.student_count);
                $("#vehicle_capacity").val(response.routedetails.capacity);
            }
        }
        commonAjax(params);
    } else {
        $("#routeDetails").html("");
        $("#vehicle_capacity").val("");
    }
});
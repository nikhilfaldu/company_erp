<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::model($data, ['id'=>'editholiday_form','route' => ['holiday.update', $data->id]]) !!}
                    @include('Holiday::fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
        <!-- /.card -->
    </div>
    </div>
</section>
{!! JsValidator::formRequest('Holiday\Http\Requests\CreateHolidayRequest', '#editholiday_form') !!}
<script>
    $("#editholiday_form").submit(function() {
        event.preventDefault();
        var form = $(this);
        if ($(this).valid()) {
            var url = "{{ route('holiday.update',$data->id) }}";
            ajaxHandler(form, url, 'PATCH', '#editholiday_form', '#saveholiday', '#newHolidayEntry', '#holiday_table');
            return false;
        }
    });
</script>
<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::model($data, ['id'=>'editleavetype_form','route' => ['leavetype.update', $data->id]]) !!}
                    @include('StaffLeaveType::fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
        <!-- /.card -->
    </div>
    </div>
</section>
{!! JsValidator::formRequest('StaffLeaveType\Http\Requests\CreateLeaveTypeRequest', '#editleavetype_form') !!}
<script>
    $("#editleavetype_form").submit(function() {
        event.preventDefault();
        var form = $(this);
        if ($(this).valid()) {
            var url = "{{ route('leavetype.update',$data->id) }}";
            ajaxHandler(form, url, 'PATCH', '#editleavetype_form', '#saveleavetype', '#newLeaveTypeEntry', '#leavetype_table');
            return false;
        }
    });
</script>
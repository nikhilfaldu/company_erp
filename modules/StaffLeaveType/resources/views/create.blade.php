<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::open(['route' => 'leavetype.store', 'id' => 'createleavetype_form']) !!}
                    @include('StaffLeaveType::fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
        <!-- /.card -->
    </div>
    </div>
</section>
{!! JsValidator::formRequest('StaffLeaveType\Http\Requests\CreateLeaveTypeRequest', '#createleavetype_form') !!}
<script>
    $("#createleavetype_form").submit(function() {
        event.preventDefault();
        var form = $(this);
        if ($(this).valid()) {
            ajaxHandler(form, "{{ route('leavetype.store') }}", 'post', '#createleavetype_form',
                '#saveleavetype', '#newLeaveTypeEntry', '#leavetype_table');
                return false;
        }
    });
</script>

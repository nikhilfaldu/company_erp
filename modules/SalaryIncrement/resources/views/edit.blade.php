<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::model($data, ['id'=>'editsalaryincrement_form','route' => ['salary-increments.update', $data->id]]) !!}
                    @include('SalaryIncrement::fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
        <!-- /.card -->
    </div>
    </div>
</section>
{!! JsValidator::formRequest('SalaryIncrement\Http\Requests\CreateSalaryIncrementRequest', '#editsalaryincrement_form') !!}
<script>
    $("#editsalaryincrement_form").submit(function() {
        event.preventDefault();
        var form = $(this);
        if ($(this).valid()) {
            var url = "{{ route('salary-increments.update',$data->id) }}";
            ajaxHandler(form, url, 'PATCH', '#editsalaryincrement_form', '#savesalaryincrement', '#newSalaryIncrementEntry', '#Salary_increment_user_table');
            return false;
        }
    });
</script>
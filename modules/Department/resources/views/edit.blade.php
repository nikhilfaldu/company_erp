<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::model($data, ['id'=>'editdepartment_form','route' => ['department.update', $data->id]]) !!}
                    @include('Department::fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
        <!-- /.card -->
    </div>
    </div>
</section>
{!! JsValidator::formRequest('Department\Http\Requests\CreateDepartmentRequest', '#editdepartment_form') !!}
<script>
     var editDepartmentRoute = {
        update: "{{ route('department.update', $data->id) }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/department/edit.js')) }}"></script>
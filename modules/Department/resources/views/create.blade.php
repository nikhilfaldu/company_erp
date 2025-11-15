<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::open(['route' => 'department.store','id'=>'createdepartment_form']) !!}
                    @include('Department::fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
        <!-- /.card -->
    </div>
    </div>
</section>
{!! JsValidator::formRequest('Department\Http\Requests\CreateDepartmentRequest', '#createdepartment_form') !!}
<script>
     var createDepartmentRoute = {
        store: "{{ route('department.store') }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/department/create.js')) }}"></script>

<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::open(['route' => 'leavebalance.store','id'=>'createleavebalance_form']) !!}
                    @include('StaffLeaveBalance::fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
        <!-- /.card -->
    </div>
    </div>
</section>
{!! JsValidator::formRequest('StaffLeaveBalance\Http\Requests\CreateLeaveBalanceRequest', '#createleavebalance_form') !!}
<script>
     var createLeaveBalanceRoute = {
        store: "{{ route('leavebalance.store') }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/leavebalance/create.js')) }}"></script>
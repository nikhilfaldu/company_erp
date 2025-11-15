<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::open(['route' => 'holiday.store','id'=>'createholiday_form']) !!}
                    @include('Holiday::fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
        <!-- /.card -->
    </div>
    </div>
</section>
{!! JsValidator::formRequest('Holiday\Http\Requests\CreateHolidayRequest', '#createholiday_form') !!}
<script>
     var createholidayRoute = {
        store: "{{ route('holiday.store') }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/holiday/create.js')) }}"></script>
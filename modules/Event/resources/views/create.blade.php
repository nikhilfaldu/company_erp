<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::open(['route' => 'event.store','id'=>'createevent_form']) !!}
                    @include('Event::fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
        <!-- /.card -->
    </div>
    </div>
</section>
{!! JsValidator::formRequest('Event\Http\Requests\CreateEventRequest', '#createevent_form') !!}
<script>
     var createeventRoute = {
        store: "{{ route('event.store') }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/event/create.js')) }}"></script>
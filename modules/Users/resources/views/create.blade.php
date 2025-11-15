<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::open(['route' => 'users.store', 'id' => 'createusers_form']) !!}
                    @include('Users::fields')
                    {!! Form::close() !!}

                </div>
            </div>
        </div>
        <!-- /.card -->
    </div>
    </div>
</section>
{!! JsValidator::formRequest('Users\Http\Requests\CreateUserRequest', '#createusers_form') !!}
<script>
    $("#createusers_form").submit(function() {
        event.preventDefault();
        var form = $(this);
        if ($(this).valid()) {
            ajaxHandler(form, "{{ route('users.store') }}", 'post', '#createusers_form', '#saveusers',
                '#newUserEntry', '#user_table');
            return false;
        }
    });
</script>

<script src="{{ asset(mix('js/page-level-js/users/users.js')) }}"></script>

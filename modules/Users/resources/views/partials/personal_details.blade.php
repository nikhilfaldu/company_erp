<div class="row">
    <!-- Personal Details Form with Image Upload -->
    <div class="col-md-12">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Personal Details</h3>
            </div>
            {!! Form::open([
                'route' => ['users.updatePersonalDetails', $users->id],
                'method' => 'PUT',
                'files' => true,
            ]) !!}
            <div class="card-body row">
                <div class="col-md-6">
                    <!-- Profile Image Upload -->
                    <div class="form-group text-center">
                        <label><strong>Profile Image (Only jpg, jpeg, png Allowed) *</strong></label>
                        <div class="imageWrapper">
                            @if (isset($users->details->image))
                                <img class="image-product-logo" style="height:200px;width:200px"
                                    src="{{ asset($users->details->image) }}">
                            @else
                                <img class="image-product-logo" style="height:200px;width:200px"
                                    src="http://dummyimage.com/400x200/f5f5f5/000000&text=Please+Choose+Profile">
                            @endif
                            <button class="file-upload {{ $errors->has('image') ? 'is-invalid' : '' }}">
                                <input type="file" name="image" class="file-input form-control">Choose Profile
                            </button>
                            {!! $errors->first('image', '<span class="error invalid-feedback">:message</span>') !!}
                        </div>
                        <h3 class="profile-username text-center mt-5">{{ $users->first_name }} {{ $users->last_name }}
                        </h3>
                        <p class="text-muted text-center">
                            {{ $users->details->designation }}
                            <br />

                            @if (Auth::user()->can('update users'))
                                @if ($users->status == config('constants.STATUS.INACTIVE'))
                                    <button id="user-status-btn-{{ $users->id }}" type="button"
                                        class="btn btn-sm bg-danger text-white" data-id="{{ $users->id }}"
                                        data-url="{{ route('users.blockUnblockStatus', $users->id) }}"
                                        title="Click to activate">
                                        {{ config('constants.STATUS.INACTIVE') }}
                                    </button>
                                @else
                                    <button type="button" class="btn btn-sm bg-success text-white" disabled
                                        title="Already active">
                                        {{ config('constants.STATUS.ACTIVE') }}
                                    </button>
                                @endif
                            @else
                                <span
                                    class="badge text-center {{ $users->status == config('constants.STATUS.INACTIVE') ? 'bg-danger' : 'bg-success' }}">
                                    {{ $users->status }}
                                </span>
                            @endif
                        </p>
                    </div>
                </div>
                <div class="col-md-6">

                    <!-- User Details -->
                    <div class="form-group">
                        <label><strong>First Name</strong></label>
                        {!! Form::text('first_name', $users->first_name, [
                            'class' => 'form-control',
                            'placeholder' => 'Enter First Name',
                            'id' => 'first_name',
                        ]) !!}
                    </div>
                    <div class="form-group">
                        <label><strong>Last Name</strong></label>
                        {!! Form::text('last_name', $users->last_name, [
                            'class' => 'form-control',
                            'placeholder' => 'Enter Last Name',
                            'id' => 'last_name',
                        ]) !!}
                    </div>
                    <div class="form-group">
                        <label><strong>Email</strong></label>
                        {!! Form::email('email', $users->email, [
                            'class' => 'form-control',
                            'placeholder' => 'Enter Email',
                            'id' => 'email',
                        ]) !!}
                    </div>
                    <div class="form-group">
                        <label><strong>Mobile Number</strong></label>
                        {!! Form::text('mobile_number', $users->mobile_number, [
                            'class' => 'form-control',
                            'placeholder' => 'Enter Mobile Number',
                            'id' => 'mobile_number',
                        ]) !!}
                    </div>
                    <div class="form-group">
                        <label><strong>Aadhar Number</strong></label>
                        {!! Form::number('aadhar_number', $users->details->aadhar_number, [
                            'class' => 'form-control',
                            'placeholder' => 'Aadhar Number',
                            'id' => 'aadhar_number',
                        ]) !!}
                    </div>
                    <div class="form-group">
                        <label><strong>Pan Number</strong></label>
                        {!! Form::text('pan_number', $users->details->pan_number, [
                            'class' => 'form-control',
                            'placeholder' => 'Enter PAN Number',
                            'id' => 'pan_number',
                        ]) !!}
                    </div>
                    @if (Auth::user()->hasRole('Super Admin'))
                        <div class="form-group">
                            <label><strong>Role</strong></label>
                            {!! Form::select('roles', $roles, $userRole, [
                                'class' => 'form-control select2',
                                'placeholder' => 'Select Role',
                            ]) !!}
                            {!! $errors->first('roles', '<span class="error invalid-feedback d-block">:message</span>') !!}
                        </div>
                    @endif

                    <div class="form-group text-center">
                        {!! Form::submit('Update Personal Details', ['class' => 'btn btn-primary', 'id' => 'updatePersonalDetails']) !!}
                    </div>
                </div>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).on("click", "[id^='user-status-btn-']", function() {
        var userId = $(this).data("id");
        var url = $(this).data("url");
        var $btn = $(this);

        var params = $.extend({}, doAjax_params_default);
        params["url"] = url;
        params["requestType"] = "POST";
        params["successCallbackFunction"] = function(result) {
            toastr.success(result.success);
            window.location.reload();
        };

        var confirmStatusChange = function() {
            commonAjax(params);
        };

        commonAlert(confirmStatusChange);
    });
</script>

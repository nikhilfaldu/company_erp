<div class="box box-primary">
    <div class="box-header no-border container-fluid">
        <h3 class="box-title my-3">Role Detail</h3>

    </div>
    <div class="box-body container-fluid">
        <div class="row" id="msg"></div>
        <div class="row">
            <!-- Name Field -->
            <div class="form-group ast-required col-sm-6">
                {!! Form::label('name', 'Name', ['class' => 'form-label']) !!}
                {!! Form::text('name', null, [
                    'class' => 'form-control ' . ($errors->has('name') ? 'is-invalid' : ''),
                    'placeholder' => 'Enter Role Name',
                ]) !!}
                {!! $errors->first('name', '<span class="error invalid-feedback">:message</span>') !!}
            </div>
        </div>
    </div>
</div>
<div class="container-fluid permission-group-title">
    <h3 class="box-title  my-3">Module Permissions</h3>
    <div class="global-select-container">
        <button type="button" class="btn btn-primary select-all-global">Select All Permissions</button>
    </div>
</div>
<div class="form-group {{ $errors->has('role_permissions') ? 'is-invalid' : '' }}">
    @foreach (config('constants.PERMISSIONS') as $permission_group_name => $permission_group)
        <div class="container-fluid">
            <div class="row px-3 permission-group-title">
                <div class="col-lg-8">
                    <h3 class="main-title mt-2">{{ ucwords(str_replace('_', ' ', $permission_group_name)) }}</h3>
                </div>
                <div class="col-lg-4 text-right">
                    <button type="button" class="btn btn-primary select-all" 
                        data-group="{{ $permission_group_name }}">Select All</button>
                </div>
            </div>

            <div class="px-3 mt-2">
                @foreach ($permission_group as $permission_name => $permission_label)
                    <div class="d-flex align-items-center {{ $errors->has('role_permissions') ? 'has-error' : '' }}">
                        <div class="custom-control custom-checkbox">
                            <input name="role_permissions[]" id="{{ $permission_name }}" type="checkbox"
                                class="custom-control-input custom-control-input-danger custom-control-input-outline permission-checkbox {{ $permission_group_name }}"
                                value="{{ $permission_name }}"
                                {{ isset($role->permissions) && $role->permissions->contains('name', $permission_name) ? 'checked' : '' }}>
                            <label for="{{ $permission_name }}" class="custom-control-label">
                                &nbsp;{{ ucfirst($permission_label) }}
                            </label>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <hr />
    @endforeach
</div>
{!! $errors->first('role_permissions', '<span class="error invalid-feedback">:message</span>') !!}
</div>
<!-- Submit Field -->
<div class="form-group mx-2 my-4 page-btn">
    {!! Form::submit('Save', ['id' => 'saverole', 'class' => 'btn btn-primary']) !!}
    <a href="{!! route('role.index') !!}" class="btn btn-secondary">Cancel</a>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".select-all").forEach(button => {
            button.addEventListener("click", function () {
                let group = this.getAttribute("data-group");
                let checkboxes = document.querySelectorAll("." + group);
                
                let allChecked = Array.from(checkboxes).every(checkbox => checkbox.checked);
                
                checkboxes.forEach(checkbox => {
                    checkbox.checked = !allChecked;
                });
            });
        });
    });

    document.querySelector(".select-all-global").addEventListener("click", function () {
            let allCheckboxes = document.querySelectorAll(".permission-checkbox");
            
            let allChecked = Array.from(allCheckboxes).every(checkbox => checkbox.checked);

            allCheckboxes.forEach(checkbox => {
                checkbox.checked = !allChecked;
            });
        });
</script>
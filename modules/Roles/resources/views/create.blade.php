@extends('layouts.app')
@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-12 main-title-flex">
                <h1 class="m-0">Add Role Details</h1>
                <a href="{{ route('role.index') }}" class="btn btn-primary"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
            </div>
        </div>
        <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
</div>
<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-body">
                    {!! Form::open(['route' => 'role.store','id'=>'createrole_form']) !!}
                    @include('Roles::fields')
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
        <!-- /.card -->
    </div>
    </div>
</section>

@endsection
@section('scripts')
{!! JsValidator::formRequest('Roles\Http\Requests\CreateRoleRequest', '#createrole_form') !!}
@endsection
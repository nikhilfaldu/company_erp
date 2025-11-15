@extends('layouts.app')
@section('css')
<style>
  .nav-tabs .nav-link {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 100%;
  }
</style>
@endsection
@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-9">
                    <h1>ERP School Details ({{ $data->school_name }})
                    </h1>
                </div>
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </div>
    <section class="content user-details">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="p-2">
                        <ul class="nav nav-tabs nav-justified">
                            <li class="nav-item"><a class="nav-link active" href="#personal" data-toggle="tab">School Details</a></li>
                            <li class="nav-item"><a class="nav-link" href="#contact" data-toggle="tab">Contact Details</a></li>
                            <li class="nav-item"><a class="nav-link" href="#invoice" data-toggle="tab">Invoice Details</a></li>
                            <li class="nav-item"><a class="nav-link" href="#renewals" data-toggle="tab">Renewals</a></li>
                            <li class="nav-item"><a class="nav-link" href="#deployment" data-toggle="tab">Check System</a></li>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane active" id="personal">
                                @include('ERPSchools::partials.school_details', ['data' => $data])
                            </div>
                            
                            <div class="tab-pane" id="contact">
                                @include('ERPSchools::partials.contact_details', ['data' => $data])
                            </div>

                            <div class="tab-pane" id="invoice">
                                @include('ERPSchools::Invoice.index', ['school_id' => $data->id, 'data' => $data])
                            </div>

                            <div class="tab-pane" id="renewals">
                                @include('ERPSchools::partials.renewals_details', ['data' => $data])
                            </div>
                            
                            <div class="tab-pane" id="deployment">
                                @include('ERPSchools::partials.deployment_details', ['data' => $data])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
@if(session()->has('success'))
<script>
    $(document).ready(function() {
        toastr.success('{{ session()->get("success") }}')
    });
</script>
@endif
@endsection

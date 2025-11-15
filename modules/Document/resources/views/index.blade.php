@extends('layouts.app')
@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-9">
                    <h1>Documents</h1>
                </div>
            </div>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <!-- Filter Section -->
                        <div class="card-body filter-content" style="display: none;">
                            <h3 class="box-title popup-title m-0">Filter Documents</h3>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><b>Users</b></label>
                                        <select class="form-control select2 user-filter users-data" id="user_select"
                                            name="username" aria-invalid="false">
                                            <option value="">
                                                All
                                            </option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}">
                                                    {{ $user->first_name }} {{ $user->last_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><b>Status</b></label>
                                        <select class="form-control select2" id="status" name="status"
                                            aria-invalid="false">
                                            <option value="">
                                                All
                                            </option>
                                            <option value="{{ config('constants.STATUS.ACTIVE') }}">
                                                {{ config('constants.STATUS.ACTIVE') }}
                                            </option>
                                            <option value="{{ config('constants.STATUS.INACTIVE') }}">
                                                {{ config('constants.STATUS.INACTIVE') }}
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <button id="filter" type="submit"
                                            class="btn btn-primary filter-btn">Filter</button>
                                        <button id="filterreset" class="btn btn-secondary filter-btn">Reset</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="generate-buttons">
                            </div>
                            <table id="document_table" class="table display table-striped table-borderless dt-responsive">
                                <thead>
                                    <tr>
                                        <th>Action</th>
                                        <th>Name</th>
                                        <th>Document Name</th>
                                        <th>File</th>
                                        <th>Category</th>
                                        <th>Description</th>
                                        <th>Created By</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr class="search-row">
                                        <th>Action</th>
                                        <th>Name</th>
                                        <th>Document Name</th>
                                        <th>File</th>
                                        <th>Category</th>
                                        <th>Description</th>
                                        <th>Created By</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        var documentsRoute = {
            index: "{{ route('documents.index') }}",
            create: "{{ route('documents.create') }}",
            store: "{{ route('documents.store') }}",
            view: "{{ route('inactive-documents.view', [':documentid']) }}",
            download: "{{ route('inactive-documents.download', [':documentid']) }}",
            delete: "{{ route('inactive-documents.destroy', [':documentid']) }}"
        };
    </script>
    <script src="{{ asset(mix('js/page-level-js/documents/index.js')) }}"></script>
    <script>
        $(document).ready(function() {
            $("#showFilter").click(function() {
                $(".filter-content").slideToggle(250);
            });
        });
    </script>
@endsection

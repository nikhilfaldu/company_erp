@extends('layouts.app')
@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1>Face Attendance</h1>
                </div>
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <!-- /.card-header -->
                        <div class="card-body">
                            <h3 class="box-title popup-title m-0">Filter Face Attendance Data</h3>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><b>From Date</b></label>
                                        <input class="form-control " placeholder="Select From Date" name="start_date"
                                            type="text" readonly id="start_date">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><b>To Date</b></label>
                                        <input class="form-control " placeholder="Select To Date" name="end_date"
                                            type="text" readonly id="end_date">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><b>Department</b></label>
                                        <select class="form-control select2" id="department_select" name="department">
                                            <option value="">All</option>
                                            @foreach ($departments as $dept)
                                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><b>User Name</b></label>
                                        <select class="select2" id="filteruser" name="user_id">
                                            <option value="">All</option>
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
                                        <button id="filterFaceAttendanceTable"
                                            class="btn btn-primary filter-btn">Filter</button>
                                        <button id="filterreset" class="btn btn-secondary filter-btn">Reset</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-12">
                    <div class="card">
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="generate-buttons col-md-12 text-right">
                                    <button type="button" class="btn btn-primary" data-toggle="modal"
                                        data-target="#calculateModal">
                                        Calculate Attendance
                                    </button>
                                </div>
                            </div>
                            <table id="faceAttendance_table"
                                class="table display table-striped table-borderless dt-responsive">
                                <thead>
                                    <tr>
                                        <th>Action</th>
                                        <th>Name</th>
                                        <th>Time In</th>
                                        <th>Time Out</th>
                                        <th>Total Hours</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr class="search-row">
                                        <th>Action</th>
                                        <th>Name</th>
                                        <th>Time In</th>
                                        <th>Time Out</th>
                                        <th>Total Hours</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </section>

    <!-- Calculate Modal -->
    <div class="modal fade" id="calculateModal" tabindex="-1" role="dialog" aria-labelledby="calculateModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="calculateModalLabel">Calculate Attendance</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="calculateForm">
                        <div class="form-group">
                            <label for="calculateDate">Select Date</label>
                            <input type="text" class="form-control attendance-datepicker" id="calculateDate"
                                name="calculate_date" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /.modal -->
@endsection

@section('scripts')
    <script>
        var faceAttendanceRoute = {
            index: "{{ route('faceAttendances.index') }}",
            delete: "{{ route('faceAttendances.destroy', ':did') }}",
            calculate: "{{ route('faceAttendances.calculate') }}",
        };
    </script>
    <script src="{{ asset(mix('js/page-level-js/FaceAttendance/index.js')) }}"></script>
@endsection

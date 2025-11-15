@extends('layouts.app')
@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-9">
                    <h1>Salary Details</h1>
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
                            <h3 class="box-title popup-title m-0">Filter Data</h3>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><b>Department</b></label>
                                        <select class="form-control select2 department-filter" id="department_select"
                                            name="department" aria-invalid="false">
                                            <option value="">
                                                All
                                            </option>
                                            @foreach ($department as $dept)
                                                <option value="{{ $dept->id }}">
                                                    {{ $dept->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><b>Users</b></label>
                                        <select class="select2 users-data" id="filteruser">
                                            <option value="">
                                                All
                                            </option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}">
                                                    {{ $user->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><b>Month</b></label>
                                        <select class="select2" id="filtermonth">
                                            <option value="">
                                                All
                                            </option>
                                            @foreach (range(1, 12) as $month)
                                                @if (request()->get('month') == date('F', strtotime('2016-' . $month)))
                                                    <option selected value="{{ date('F', strtotime('2016-' . $month)) }}">
                                                        {{ date('F', strtotime('2016-' . $month)) }}
                                                    </option>
                                                @else
                                                    <option value="{{ date('F', strtotime('2016-' . $month)) }}">
                                                        {{ date('F', strtotime('2016-' . $month)) }}
                                                    </option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><b>Year</b></label>
                                        <select class="select2" id="filteryear">
                                            <option value="">
                                                All
                                            </option>
                                            @for ($year = date('Y'); $year > date('Y') - 5; $year--)
                                                @if (request()->get('year') == $year)
                                                    <option selected value="{{ $year }}">
                                                        {{ $year }}
                                                    </option>
                                                @else
                                                    <option value="{{ $year }}">
                                                        {{ $year }}
                                                    </option>
                                                @endif
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <button id="filtersalarytable" class="btn btn-primary filter-btn">Filter</button>
                                    <button id="filterreset" class="btn btn-secondary filter-btn">Reset</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12">

                    <div class="card">
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div id="item-lists">
                                @include('SalaryGenerate::salarydetails.ajaxtable')
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </section>
    @include('SalaryGenerate::salarydetails.modalReport')

@endsection
@section('scripts')
    <script>
        var salarydetailsRoute = {
            export: "{{ route('export-salary-details') }}",
        };
    </script>
    <script src="{{ asset(mix('js/page-level-js/salarydetails/index.js')) }}"></script>
@endsection

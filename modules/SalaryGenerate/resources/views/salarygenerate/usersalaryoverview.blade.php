<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <!-- /.card-header -->
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label><b>Month</b></label>
                                    <select class="select2" id="filtermonth">
                                        <option value="">
                                            All
                                        </option>
                                        @foreach(range(1,12) as $month)

                                        @if(request()->get('month') == date("F", strtotime('2016-'.$month)))
                                        <option selected value="{{date("F", strtotime('2016-'.$month))}}">
                                            {{date("F", strtotime('2016-'.$month))}}
                                        </option>
                                        @else
                                        <option value="{{date("F", strtotime('2016-'.$month))}}">
                                            {{date("F", strtotime('2016-'.$month))}}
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
                                        @if(request()->get('year') == $year)
                                        <option selected value="{{$year}}">
                                            {{$year}}
                                        </option>
                                        @else
                                        <option value="{{$year}}">
                                            {{$year}}
                                        </option>
                                        @endif
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <button id="filtersalarytable" class="btn btn-primary filter-btn">Filter</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <!-- /.card-header -->
                    <div class="card-body">

                        <h3 class="main-title" style="margin-top:0px">Salary</h3>
                        <div class="table-responsive">
                            <table id="salary_ad_table" class="table display table-striped table-borderless dt-responsive">
                                <thead>
                                    <tr>
                                        <th class="desktop tablet">Salary Month</th>
                                        <th class="desktop tablet">Base Pay</th>
                                        <th class="desktop tablet">Grade Pay</th>
                                        <th class="desktop tablet">DA</th>
                                        <th class="desktop tablet">HRA</th>
                                        <th class="desktop tablet">Medical</th>
                                        <th class="desktop tablet">TA</th>
                                        <th class="desktop tablet">Special Pay</th>
                                        <th class="desktop tablet">Arrears</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($usersalarydata as $data)
                                    <tr>
                                        <td>
                                            {{ $data->for_month}}
                                        </td>
                                        <td>
                                            {{ $data->base_pay}}
                                        </td>
                                        <td>
                                            {{$data->grade_pay}}
                                        </td>
                                        <td>
                                            {{$data->DA}}
                                        </td>
                                        <td>
                                            {{$data->HRA}}
                                        </td>
                                        <td>
                                            {{$data->medical}}
                                        </td>
                                        <td>
                                            {{$data->TA}}
                                        </td>
                                        <td>
                                            {{$data->special_pay}}
                                        </td>
                                        <td>
                                            {{$data->arrears}}
                                        </td>
                                    </tr>
                                    @endforeach
                                    <tr>
                                        <td>
                                            <b>Total : </b>
                                        </td>
                                        <td>
                                            <b>{{ $usersalarydata->sum('base_pay') }}</b>
                                        </td>
                                        <td>
                                            <b>{{ $usersalarydata->sum('grade_pay') }}</b>
                                        </td>
                                        <td>
                                            <b>{{ $usersalarydata->sum('DA') }}</b>
                                        </td>
                                        <td>
                                            <b>{{ $usersalarydata->sum('HRA') }}</b>
                                        </td>
                                        <td>
                                            <b>{{ $usersalarydata->sum('medical') }}</b>
                                        </td>
                                        <td>
                                            <b>{{ $usersalarydata->sum('TA') }}</b>
                                        </td>
                                        <td>
                                            <b>{{ $usersalarydata->sum('special_pay') }}</b>
                                        </td>
                                        <td>
                                            <b>{{ $usersalarydata->sum('arrears') }}</b>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <h3 class="main-title mt-3" style="margin-top:0px">Deduction</h3>
                        <div class="table-responsive">
                            <table id="salary_deduct_table" class="table display table-striped table-borderless dt-responsive">
                                <thead>
                                    <tr>
                                        <th class="desktop tablet">Salary Month</th>
                                        <th class="desktop tablet">EPF</th>
                                        <th class="desktop tablet">It</th>
                                        <th class="desktop tablet">Bond Amount</th>
                                        <th class="desktop tablet">Leave Days (LWP)</th>
                                        <th class="desktop tablet">Leave Days Deduction</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($usersalarydata as $data)
                                    <tr>
                                        <td>
                                            {{ $data->for_month}}
                                        </td>
                                        <td>
                                            {{ $data->epf}}
                                        </td>
                                        <td>
                                            {{$data->it}}
                                        </td>
                                        <td>
                                            {{$data->bond_amount}}
                                        </td>
                                        <td>
                                            {{$data->leave_days_lwp}} days
                                        </td>
                                        <td>
                                            {{$data->lwp_deduction}}
                                        </td>
                                    </tr>
                                    @endforeach
                                    <tr>
                                        <td>
                                            <b>Total : </b>
                                        </td>
                                        <td>
                                            <b>{{ $usersalarydata->sum('epf') }}</b>
                                        </td>
                                        <td>
                                            <b>{{ $usersalarydata->sum('it') }}</b>
                                        </td>
                                        <td>
                                            <b>{{ $usersalarydata->sum('bond_amount') }}</b>
                                        </td>
                                        <td>
                                            <b>{{ $usersalarydata->sum('leave_days_lwp') }} days</b>
                                        </td>
                                        <td>
                                            <b>{{ $usersalarydata->sum('lwp_deduction') }}</b>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <h5>Net Total : {{ $usersalarydata->sum('net_total') }}</h5>
                    </div>
                </div>
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
</section>
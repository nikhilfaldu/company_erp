<div class="generate-buttons">
    @can('export salary data')
    <button class="btn btn-dark exportData"><i class="fa fa-file-excel"></i>&nbsp; Export Detail</button>
    <button data-toggle="modal" data-target="#exportBankreport" class="btn btn-dark"><i class="fa fa-file-excel"></i>&nbsp; Export Bank Report</button>
    @endcan
</div>
<h3 class="main-title" style="margin-top:0px">Salary</h3>
<div class="table-responsive">
    <table id="salary_add_table" class="table display table-striped table-borderless dt-responsive">
        <thead>
            <tr>
                <th class="desktop tablet">User Name</th>
                <th class="desktop tablet">Salary Month</th>
                <th class="desktop tablet">Payment Status</th>
                <th class="desktop tablet">Net Total</th>
                <th class="desktop tablet">Base Pay</th>
                <th class="desktop tablet">Grade Pay</th>
                <th class="desktop tablet">DA</th>
                <th class="desktop tablet">HRA</th>
                <th class="desktop tablet">Medical</th>
                <th class="desktop tablet">TA</th>
                <th class="desktop tablet">Special Pay</th>
                <th class="desktop tablet">Arrears</th>
                <th class="desktop tablet">EPF</th>
                <th class="desktop tablet">It</th>
                <th class="desktop tablet">Bond Amount</th>
                <th class="desktop tablet">Leave Days (LWP Deduction)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($usersalarydata as $data)
            <tr>
                <td>
                    <a href="{{ route('usersalarylist', $data->SalaryUser->id)}}">{{ $data->SalaryUser->first_name}} {{ $data->SalaryUser->last_name}}</a>
                </td>
                <td>
                    {{ $data->for_month}}
                </td>
                <td>

                    <span class="{{ $data->payment_status == "Paid" ? "badge bg-success" : "badge bg-warning" }}">{{$data->payment_status}}</span>
                </td>
                <td>
                    {{ $data->net_total}}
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
                    {{$data->leave_days_lwp}} days ({{$data->lwp_deduction}})
                </td>
            </tr>
            @endforeach
            <tr>
                <td colspan="3">
                    <b>Total : </b>
                </td>
                <td>
                    <b>{{ $usersalarydata->sum('net_total') }}</b>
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
                    <b>{{ $usersalarydata->sum('leave_days_lwp') }} days ({{ $usersalarydata->sum('lwp_deduction') }})</b>
                </td>
            </tr>
        </tbody>
    </table>
</div>
<h3 class="main-title mt-3">Net Total : {{ $usersalarynettotal }}</h3>
<div class="salary-pagination">
    {!! $usersalarydata->onEachSide(1)->links('pagination::bootstrap-5') !!}
</div>
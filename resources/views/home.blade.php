@extends('layouts.app')

@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-9">
                    <h1>Dashboard</h1>
                </div>
            </div>
        </div>
    </div>
    <section class="content staff-home">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-12">
                        <div class="row">
                            @can('read users')
                                <div class="col-md-3 col-sm-6 col-12">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-info"><i class="far fa-bookmark"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Users</span>
                                            <span class="info-box-number">{{ $UserCount }}</span>
                                            <a href="{{ route('users.index') }}" class="small-box-footer">More info <i
                                                    class="fas fa-arrow-circle-right"></i></a>
                                        </div>
                                    </div>

                                </div>
                            @endcan
       
                            <div class="col-md-3 col-sm-6 col-12">
                                <div class="info-box">
                                    <span class="info-box-icon bg-info"><i class="far fa-bookmark"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Absent Staff Today</span>
                                        <span class="info-box-number">{{ count($staffAbsent) }}</span>
                                        <a href="#" data-toggle="modal" data-target="#absentStaffModal"
                                            class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                                    </div>
                                </div>
                            </div>
                            @can('manage passbook')
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-header border-0">
                                            <div class="d-flex justify-content-between">
                                                <h3 class="card-title">Expense Chart</h3>
                                                <a href="{{ route('passbook') }}">View Full Report</a>
                                            </div>
                                        </div>
                                        <div class="card-footer">
                                            <div class="row">
                                                <div class="col-sm-4 col-6">
                                                    <div class="description-block border-right">
                                                        <span class="description-percentage text-danger"><i
                                                                class="fas fa-caret-down"></i></span>
                                                        <h5 class="description-header">₹
                                                            {{ currencyFormat($passbookCounts->total_expense_debit) }}</h5>
                                                        <span class="description-text">EXPENSE DEBIT</span>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4 col-6">
                                                    <div class="description-block border-right">
                                                        <span class="description-percentage text-success"><i
                                                                class="fas fa-caret-up"></i></span>
                                                        <h5 class="description-header">₹
                                                            {{ currencyFormat($passbookCounts->total_expense_credit) }}</h5>
                                                        <span class="description-text">EXPENSE CREDIT</span>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4 col-6">
                                                    <div class="description-block">
                                                        <span class="description-percentage text-danger"><i
                                                                class="fas fa-caret-down"></i></span>
                                                        <h5 class="description-header">₹
                                                            {{ currencyFormat($passbookCounts->total_salary_paid) }}</h5>
                                                        <span class="description-text">SALARY PAID</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="d-flex">
                                                <p class="d-flex flex-column">
                                                    <span class="text-bold text-lg">₹
                                                        {{ number_format($passbookGraph->sum('total_credit'), 2, '.', ',') }}</span>
                                                    <span>Total Credit</span>
                                                </p>
                                                <p class="ml-auto d-flex flex-column text-right">
                                                    <span class="text-bold text-lg">₹
                                                        {{ number_format($passbookGraph->sum('total_debit'), 2, '.', ',') }}</span>

                                                    <span>Total Debit</span>
                                                </p>
                                            </div>
                                            <div class="position-relative mb-4">
                                                <div class="chartjs-size-monitor">
                                                    <div class="chartjs-size-monitor-expand">
                                                        <div class=""></div>
                                                    </div>
                                                    <div class="chartjs-size-monitor-shrink">
                                                        <div class=""></div>
                                                    </div>
                                                </div>
                                                <canvas id="expense-chart" height="200" width="493"
                                                    style="display: block; width: 493px; height: 200px;"
                                                    class="chartjs-render-monitor"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endcan

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card fixed-width-card">
                    <div class="card-header  border-0">
                        <div class="d-flex justify-content-between">
                            <h3 class="card-title">
                                <i class="ion ion-clipboard mr-1"></i>
                                Birthday's Today
                            </h3>
                            <a href="#" data-toggle="modal" data-target="#modalBirthdays">Upcoming Birthdays</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="todo-list" data-widget="todo-list">
                            @php
                                $todayStaffBirthdays = $staffBirthdays->filter(function ($birthday) {
                                    return date('m-d', strtotime($birthday->date_of_birth)) == date('m-d');
                                });
                            @endphp
                            @if (count($todayStaffBirthdays) > 0)
                                <h3 class="main-title">Staff</h3>
                            @endif
                            @foreach ($todayStaffBirthdays as $birthday)
                                @if (date('m-d', strtotime($birthday->date_of_birth)) == date('m-d'))
                                    <li data-toggle="tooltip" data-placement="right"
                                        title=" {{ \Carbon\Carbon::parse(\Carbon\Carbon::now())->diffInDays(date('d. M', strtotime($birthday->date_of_birth . ' +1 day'))) }} Days Remaining">
                                        <a href="javascript:void(0)">
                                            <i class="fa fa-birthday-cake"></i>
                                            @php
                                                $img =
                                                    $birthday->image != null && $birthday->image != 'undefined'
                                                        ? asset('storage/profile_img/' . $birthday->image)
                                                        : asset('images/logo.jpeg');

                                            @endphp
                                            <span class="text"><img
                                                    style="width: 40px !important;height: 1% !important;"
                                                    src="{{ $img }}" class="img-circle elevation-2"></span>
                                            <span class="text">{{ $birthday->first_name }} {{ $birthday->last_name }}</span>
                                        </a>
                                        <small
                                            class="badge badge-success">{{ date('d. M. Y', strtotime($birthday->date_of_birth)) }}</small>
                                    </li>
                                @endif
                            @endforeach
                            @if (count($todayStaffBirthdays) <= 0)
                                <li><span class="text">No Data Found</span></li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card fixed-width-card">
                    <div class="card-header  border-0">
                        <div class="d-flex justify-content-between">
                            <h3 class="card-title">
                                <i class="ion ion-clipboard mr-1"></i>
                                Work Anniversaries Today
                            </h3>
                            <a href="#" data-toggle="modal" data-target="#modalAnniversary">Upcoming
                                Anniversaries</a>
                        </div>
                    </div>
                    <div class="card-body">
                        @php
                            $todayStaffAnniversaries = $anniversaries->filter(function ($anniversary) {
                                return date('m-d', strtotime($anniversary->joining_date)) == date('m-d');
                            });

                        @endphp
                        <ul class="todo-list" data-widget="todo-list">
                            @foreach ($todayStaffAnniversaries as $anniversary)
                                @if (date('m-d', strtotime($anniversary->joining_date)) == date('m-d'))
                                    <li data-toggle="tooltip" data-placement="right"
                                        title=" {{ \Carbon\Carbon::parse(\Carbon\Carbon::now())->diffInDays(date('d. M', strtotime($anniversary->joining_date . ' +1 day'))) }} Days Remaining">
                                        @php
                                            $img =
                                                $anniversary->image != null && $anniversary->image != 'undefined'
                                                    ? asset('storage/profile_img/' . $anniversary->image)
                                                    : asset('images/logo.jpeg');

                                        @endphp
                                        <a href="javascript:void(0)">
                                            <i class="fa fa-birthday-cake"></i>
                                            <span class="text"><img
                                                    style="width: 40px !important;height: 1% !important;"
                                                    src="{{ $img }}" class="img-circle elevation-2"></span>
                                            <span class="text">{{ $anniversary->first_name }} {{ $anniversary->last_name }}</span>
                                        </a>
                                        <small
                                            class="badge badge-success">{{ date('d. M. Y', strtotime($anniversary->joining_date)) }}</small>
                                    </li>
                                @endif
                            @endforeach
                            @if (count($todayStaffAnniversaries) <= 0)
                                <li><span class="text">No Data Found</span></li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="card fixed-width-card">
                    <div class="card-header  border-0">
                        <h3 class="card-title">
                            <i class="ion ion-clipboard mr-1"></i>
                            Circulars
                        </h3>
                    </div>
                    <div class="card-body">
                        <ul class="todo-list" data-widget="todo-list">
                            @foreach ($circulars as $circular)
                                <li class="main-title-flex">
                                    <span><a href="{{ route('circulars.download', $circular->id) }}"><span
                                                class="text">{{ $circular->title }}</span></a>
                                        <small class="badge badge-danger"><i class="far fa-clock"></i>
                                            {!! $circular->created_at->format('d. M. Y') !!}</small>
                                    </span>
                                    <span>
                                        <a title="download" href="{{ route('circulars.download', $circular->id) }}"><i
                                                class="fas fa-download"></i></a>
                                        <span>
                                </li>
                            @endforeach
                            @if (count($circulars) <= 0)
                                <li><span class="text">No Data Found</span></li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="modal" id="modalBirthdays" role="dialog" aria-labelledby="roleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg salary-o-popup" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 id="modeltitle" class="box-title popup-title m-0">Birthdays This Month</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="card">

                        <div class="card-body">
                            @php
                                $groupedStaffBirthdays = $staffBirthdays->groupBy(function ($birthday) {
                                    return date('d. F', strtotime($birthday->date_of_birth));
                                });
                            @endphp
                            <h3 class="main-title">Staff</h3>
                            @foreach ($groupedStaffBirthdays as $date => $group)
                                <h5><small class="badge badge-info">{{ $date }}</small></h5>
                                @foreach ($group as $birthday)
                                    <ul class="todo-list" data-widget="todo-list">
                                        <li data-toggle="tooltip" data-placement="right"
                                            title=" {{ \Carbon\Carbon::parse(\Carbon\Carbon::now())->diffInDays(date('d. M', strtotime($birthday->date_of_birth . ' +1 day'))) }} Days Remaining">
                                            <a href="javascript:void(0)">
                                                @if (date('m-d', strtotime($birthday->date_of_birth)) == date('m-d'))
                                                    <i class="fa fa-birthday-cake"></i>
                                                @endif
                                                <span class="text">{{ $birthday->first_name }} {{ $birthday->last_name }}</span>
                                            </a>
                                            <small
                                                class="badge badge-success">{{ date('d. M. Y', strtotime($birthday->date_of_birth)) }}</small>
                                        </li>
                                    </ul>
                                @endforeach
                            @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="modal" id="modalAnniversary" role="dialog" aria-labelledby="roleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg salary-o-popup" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 id="modeltitle" class="box-title popup-title m-0">Anniversaries This Month</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="card">
                        <div class="card-body">
                            @php
                                $groupedAnniversaries = $anniversaries->groupBy(function ($anniversary) {
                                    return date('d. F', strtotime($anniversary->joining_date));
                                });
                            @endphp
                            @foreach ($groupedAnniversaries as $date => $group)
                                <h5><small class="badge badge-info">{{ $date }}</small></h5>
                                <ul class="todo-list" data-widget="todo-list">
                                    @foreach ($group as $anniversary)
                                        <li data-toggle="tooltip" data-placement="right"
                                            title=" {{ \Carbon\Carbon::parse(\Carbon\Carbon::now())->diffInDays(date('d. M', strtotime($anniversary->joining_date . ' +1 day'))) }} Days Remaining">
                                            <a href="javascript:void(0)">
                                                @if (date('m-d', strtotime($anniversary->joining_date)) == date('m-d'))
                                                    <i class="fa fa-birthday-cake"></i>
                                                @endif
                                                <span class="text">{{ $anniversary->first_name }} {{ $anniversary->last_name }}</span>
                                            </a>
                                            <small
                                                class="badge badge-success">{{ date('d. M. Y', strtotime($anniversary->joining_date)) }}</small>
                                        </li>
                                    @endforeach
                                </ul>
                            @endforeach
                            @if (count($anniversaries) <= 0)
                                <li><span class="text">No Data Found</span></li>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="modal" id="absentStaffModal" role="dialog" aria-labelledby="roleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg salary-o-popup" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 id="modeltitle" class="box-title popup-title m-0">Absent Staff Today ({{ date('d-m-y') }})</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="card">
                        <div class="card-body">
                            <ul class="todo-list" data-widget="todo-list">
                                @foreach ($staffAbsent as $absent)
                                    <li>
                                        <a href="javascript:void(0)">
                                            <span class="text">{{ $absent->first_name }} {{ $absent->last_name }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                            @if (count($staffAbsent) <= 0)
                                <li><span class="text">No Data Found</span></li>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
@section('scripts')
    @can('manage passbook')
        <script>
            var data = @json($passbookGraph);

            var mode = "index";
            var intersect = true;
            var months = [];
            var credits = [];
            var debits = [];

            data.forEach(function(item) {
                var date = new Date(item.month + '-01');
                var options = {
                    year: 'numeric',
                    month: 'short'
                };
                var formattedMonth = date.toLocaleDateString('en-US', options);

                months.push(formattedMonth);
                credits.push(item.total_credit);
                debits.push(item.total_debit);
            });

            var ctx = document.getElementById("expense-chart").getContext("2d");
            var expensechart = new Chart(ctx, {
                type: "bar",
                data: {
                    labels: months,
                    datasets: [{
                            label: "Credit",
                            backgroundColor: "#000000",
                            borderColor: "#000000",
                            data: credits,
                        },
                        {
                            label: "Debit",
                            backgroundColor: "#ced4da",
                            borderColor: "#ced4da",
                            data: debits,
                        },
                    ],
                },
                options: {
                    maintainAspectRatio: false,
                    tooltips: {
                        mode: mode,
                        intersect: intersect
                    },
                    hover: {
                        mode: mode,
                        intersect: intersect
                    },
                    legend: {
                        display: false
                    },
                },
            });
        </script>
    @endcan
@endsection

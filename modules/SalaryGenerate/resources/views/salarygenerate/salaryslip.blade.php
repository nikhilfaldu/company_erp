<html>
<head>
    <meta charset="utf-8">
    <title>Salary Slip </title>
    <link href="{{asset('images/favicon.ico')}}" rel="icon">
    <link rel="stylesheet" href="{{asset('assets/css/slips.css')}}">
</head>

<body id="txtContent" class="school-invoice">
    <header class="header">
        <span><img alt="" class="logo" src="{{ asset('images/logo-transparent.png') }}"></span>
        <address>
            <p><b>UEST EDTECH PRIVATE LIMITED</b></p>
            <p>126/127, First Floor, Umiya Market, Panchasar, Rajkot, Morbi - 363641, Gujarat, India.</p>
            <p>Mob : +91 8847737347</p>
            <p>GSTIN : 24AADCU7452J1Z4</p>
        </address>
    </header>
    <article>
        <h1><b>Pay Slip ({{$salarydata->for_month}})</b></h1>
        <table class="metae">
            <tr>
                <th><span>Name</span></th>
                <td><span>{{$users->first_name}} {{$users->last_name}}</span></td>
            </tr>
            <tr>
                <th>Department</th>
                <td>{{$users->department->name}}</td>
            </tr>
        </table>
        <table class="meta">
            <tr>
                <th><span>Date Of Joining</span></th>
                <td><span>{{date('d/m/Y', strtotime($users->details->joining_date))}}</span></td>
            </tr>
            <tr>
                <th>Pan No.</th>
                <td>{{$users->details->pan_number}}</td>
            </tr>
        </table>
        <table class="inventory" cellspacing="0" cellpadding="0">
            <thead>
                <tr>
                    <th><span>Salary</span></th>
                    <th><span>Amount (Rs.)</span></th>
                    <th><span>Deduction</span></th>
                    <th><span>Amount (Rs.)</span></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    @php 
                    $value = explode('-',$salarydata->for_month);
                    $month = $value[0];
                    $year = $value[1];
                    $days = cal_days_in_month(CAL_GREGORIAN,date('m',strtotime($month)),$year);
                    @endphp
                    <td><span>Pay</span></td>
                    <td><span>{{ $salarydata->base_pay }}</span></td>
                    <td><span>C.P.F / E.P.F</span></td>
                    <td><span>{{$salarydata->epf}}</span></td>
                </tr>
                <tr>
                    <td><span>Grade Pay / DA Pay</span></td>
                    <td><span>{{$salarydata->grade_pay}}</span></td>
                    {{-- <td><span>Professional Tax</span></td>
                     --}}
                    {{-- <td><span>{{$salarydata->professional_tax}}</span></td> --}}
                    <td><span>I. T. / Bonus</span></td>
                    <td><span>{{$salarydata->it}}</span></td>
                </tr>
                <tr>
                    <td><span>DA</span></td>
                    <td><span>{{$salarydata->DA}}</span></td>
                    <td><span>Bond Amount</span></td>
                    <td><span>{{$salarydata->bond_amount}}</span></td>
                </tr>
                <tr>
                    <td><span>HRA</span></td>
                    <td><span>{{$salarydata->HRA}}</span></td>
                    <td><span>Leave Without Pay</span></td>
                    <td><span>{{ $salarydata->lwp_deduction }}</span></td>
                </tr>
                <tr>
                    <td><span>Medical</span></td>
                    <td><span>{{$salarydata->medical}}</span></td>
                    <td><span></td>
                    <td><span></span></td>
                </tr>
                <tr>
                    <td><span>TA</span></td>
                    <td><span>{{$salarydata->TA}}</span></td>
                    <td><span></span></td>
                    <td><span></span></td>
                </tr>
                <tr>
                    <td><span>Special Pay</span></td>
                    <td><span>{{$salarydata->special_pay}}</span></td>
                    <td><span></span></td>
                    <td><span></span></td>
                </tr>
                <tr>
                    <td><span>Arrears</span></td>
                    <td><span>{{$salarydata->arrears}}</span></td>
                    <td><span></span></td>
                    <td><span></span></td>
                </tr>
                <tr>
                    <td><span>Gross Total</span></td>
                    <td><span>{{$grosstotal = $salarydata->base_pay + $salarydata->grade_pay + $salarydata->DA + $salarydata->HRA + $salarydata->medical + $salarydata->TA + $salarydata->special_pay + $salarydata->arrears }}</span></td>
                    <td><span>Total Deduction</span></td>
                    <td><span>{{$totaldeduction = $salarydata->epf + $salarydata->lwp_deduction + $salarydata->professional_tax + $salarydata->it + $salarydata->bond_amount}}</span></td>
                </tr>
            </tbody>
        </table>
        <table cellspacing="0" cellpadding="0">
            <tr>
                <th><span>Net Total</span></th>
                <td><span>{{ $salarydata->net_total }}</span></td>
            </tr>
            <tr>
                <th><span>Net Total in Words</span></th>
                <td><span>@php $digit = new NumberFormatter("en", NumberFormatter::SPELLOUT);@endphp 
                            {{ $digit->format($salarydata->net_total); }} </span></td>
            </tr>
            <tr>
                @php
                $effectiveJoinDate = date('Y-m-d', strtotime("+6 months", strtotime($users->joining_date)));
                @endphp
                @if(\Carbon\Carbon::parse($users->date_of_birth)->age >= 58 && $salarydata->created_at >= '2023-11-27')
                    @php $instshare = $actual_base_pay * 0.0367; @endphp
                @else
                    @if(date('Y-m-d', strtotime($month." ". $year)) <= $effectiveJoinDate)
                        @php $instshare = 0; @endphp
                    @else 
                        @php $instshare = $salarydata->epf;  @endphp
                    @endif
                @endif
            </tr>
            <tr>
                <th><span>Leave Details</span></th>
                <td><span>{{$salarydata->leave_days_lwp}} Days (LWP)</span></td>
            </tr>
            <tr>
                <th><span>Date of issue</span></th>
                <td><span>{{date('d/m/Y', strtotime($salarydata->created_at))}}</span></td>
            </tr>
        </table>
    </article>
    <div class="brand">
        <span class="border-right">Email : info.uest.in &nbsp;</span> &nbsp;  &nbsp;
        <span>Web : www.uest.in</span>
    </div>
</body>
</html>


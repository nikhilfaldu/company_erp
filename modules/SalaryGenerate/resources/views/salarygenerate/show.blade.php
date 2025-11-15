<div class="modal-header">
    <h3 id="modeltitle" class="box-title popup-title m-0">{{ $users->first_name }} {{ $users->last_name }} - Salary
        Details</h3>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>

<div class="modal-body">
    <div class="col-md-12">
        <div class="card card-default">
            <div class="card-body">
                {!! Form::open(['route' => 'salary-generate.store', 'id' => 'salarygenerate_form']) !!}
                {!! Form::hidden('user_id', $users->id, ['id' => 'user_id']) !!}
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">

                            <label class="form-label"><b>Joining Date :
                                </b>{{ date('d/m/Y', strtotime($users->details->joining_date)) }} </label><br />
                            <label class="form-label"><b>Select Month and year : </b></label>
                            <select class="select2" name="month" id="salary-month">
                                @foreach (range(1, 12) as $month)
                                    <option @if (date('F', strtotime('-1 months')) == date('F', strtotime('2016-' . $month))) Selected @endif
                                        value="{{ date('F', strtotime('2016-' . $month)) }}">
                                        {{ date('F', strtotime('2016-' . $month)) }}
                                    </option>
                                @endforeach
                            </select>
                            <select class="select2" name="year" id="salary-year">
                                @for ($year = date('Y'); $year > date('Y') - 5; $year--)
                                    <option @if (date('Y', strtotime('-1 months')) == $year) Selected @endif
                                        value="{{ $year }}">
                                        {{ $year }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <h3 class="main-title" style="margin-top:0px">Salary : {{ $users->getLatestSalary->salary }}
                        </h3>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('base_pay', 'Base Pay *', ['class' => 'form-label']) !!}
                            {!! Form::number('base_pay', $users->getLatestSalary->salary, [
                                'class' => 'form-control ' . ($errors->has('base_pay') ? 'is-invalid' : ''),
                                'placeholder' => 'Enter Base Pay',
                            ]) !!}
                            {!! $errors->first('base_pay', '<span class="error invalid-feedback">:message</span>') !!}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('grade_pay', 'Grade Pay *', ['class' => 'form-label']) !!}
                            {!! Form::number('grade_pay', 0, [
                                'class' => 'form-control ' . ($errors->has('grade_pay') ? 'is-invalid' : ''),
                                'placeholder' => 'Enter Grade Pay',
                            ]) !!}
                            {!! $errors->first('grade_pay', '<span class="error invalid-feedback">:message</span>') !!}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('DA', 'DA', ['class' => 'form-label']) !!}
                            {!! Form::number('DA', 0, [
                                'class' => 'form-control ' . ($errors->has('DA') ? 'is-invalid' : ''),
                                'placeholder' => 'Enter DA',
                            ]) !!}
                            {!! $errors->first('DA', '<span class="error invalid-feedback">:message</span>') !!}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('HRA', 'HRA', ['class' => 'form-label']) !!}
                            {!! Form::number('HRA', 0, [
                                'class' => 'form-control ' . ($errors->has('HRA') ? 'is-invalid' : ''),
                                'placeholder' => 'Enter HRA',
                            ]) !!}
                            {!! $errors->first('HRA', '<span class="error invalid-feedback">:message</span>') !!}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('medical', 'Medical', ['class' => 'form-label']) !!}
                            {!! Form::number('medical', 0, [
                                'class' => 'form-control ' . ($errors->has('medical') ? 'is-invalid' : ''),
                                'placeholder' => 'Enter Medical',
                            ]) !!}
                            {!! $errors->first('medical', '<span class="error invalid-feedback">:message</span>') !!}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('TA', 'TA', ['class' => 'form-label']) !!}
                            {!! Form::number('TA', 0, [
                                'class' => 'form-control ' . ($errors->has('TA') ? 'is-invalid' : ''),
                                'placeholder' => 'Enter TA',
                            ]) !!}
                            {!! $errors->first('TA', '<span class="error invalid-feedback">:message</span>') !!}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('special_pay', 'Special Pay', ['class' => 'form-label']) !!}
                            {!! Form::number('special_pay', 0, [
                                'class' => 'form-control ' . ($errors->has('special_pay') ? 'is-invalid' : ''),
                                'placeholder' => 'Enter Special pay',
                            ]) !!}
                            {!! $errors->first('special_pay', '<span class="error invalid-feedback">:message</span>') !!}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('arrears', 'Arrears', ['class' => 'form-label']) !!}
                            {!! Form::number('arrears', 0, [
                                'class' => 'form-control ' . ($errors->has('arrears') ? 'is-invalid' : ''),
                                'placeholder' => 'Enter Arrears',
                            ]) !!}
                            {!! $errors->first('arrears', '<span class="error invalid-feedback">:message</span>') !!}
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <h3 class="main-title" style="margin-top:0px">Deduction</h3>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('epf', 'EPF', ['class' => 'form-label']) !!}
                            {!! Form::number('epf', 0, [
                                'class' => 'form-control ' . ($errors->has('epf') ? 'is-invalid' : ''),
                                'placeholder' => 'Enter EPF',
                            ]) !!}
                            {!! $errors->first('epf', '<span class="error invalid-feedback">:message</span>') !!}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('it', 'IT / Bonus', ['class' => 'form-label']) !!}
                            {!! Form::number('it', 0, [
                                'class' => 'form-control ' . ($errors->has('it') ? 'is-invalid' : ''),
                                'placeholder' => 'Enter IT',
                            ]) !!}
                            {!! $errors->first('it', '<span class="error invalid-feedback">:message</span>') !!}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('bond_amount', 'Bond Amount', ['class' => 'form-label']) !!}
                            {!! Form::number('bond_amount', 0, [
                                'class' => 'form-control ' . ($errors->has('bond_amount') ? 'is-invalid' : ''),
                                'placeholder' => 'Enter Bond Amount',
                            ]) !!}
                            {!! $errors->first('bond_amount', '<span class="error invalid-feedback">:message</span>') !!}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('lwp_deduction', 'Leave Deductions Amount', ['class' => 'form-label']) !!}
                            {!! Form::number('lwp_deduction', 0, [
                                'class' => 'form-control ' . ($errors->has('lwp_deduction') ? 'is-invalid' : ''),
                                'placeholder' => 'Enter Leave Deductions Amount',
                                'readonly',
                            ]) !!}
                            {!! $errors->first('lwp_deduction', '<span class="error invalid-feedback">:message</span>') !!}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('leave_days_lwp', 'Leave Days (LWP)', ['class' => 'form-label']) !!}
                            {!! Form::number('leave_days_lwp', null, [
                                'class' => 'form-control' . ($errors->has('leave_days_lwp') ? 'is-invalid' : ''),
                                'placeholder' => 'Enter LWP Leave Days',
                            ]) !!}
                            {!! $errors->first('leave_days_lwp', '<span class="error invalid-feedback">:message</span>') !!}
                        </div>
                    </div>
                    <div class="col-md-12">
                        <h3 class="main-title" style="margin-top:0px">
                            Net Earning : <span id="netEarning">0.00</span>
                        </h3>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Payment Status</label>
                            <select class="select2" name="payment_status">
                                <option value="Paid">Paid
                                </option>
                                <option value="Unpaid">Unpaid
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
                {!! Form::submit('Generate Salary', ['id' => 'generatesalary', 'class' => 'btn btn-primary']) !!}
                <button data-dismiss="modal" class="btn btn-secondary ml-2">Cancel </button>
                {!! Form::close() !!}
            </div>
        </div>
    </div>
</div>
{!! JsValidator::formRequest('SalaryGenerate\Http\Requests\CreateSalaryGenerateRequest', '#salarygenerate_form') !!}
<script>
    var salaryGenerateShowRoute = {
        store: "{{ route('salary-generate.store') }}",
        getleavecount: "{{ route('ajax.getleavecount') }}",
    };
</script>
<script src="{{ asset(mix('js/page-level-js/salarygenerate/show.js')) }}"></script>

<script>
    function getNumberValue(id) {
        return parseFloat(document.getElementById(id)?.value) || 0;
    }

    function calculateAllSalaryFields() {
        // Earnings
        let basePay = getNumberValue('base_pay');
        let gradePay = getNumberValue('grade_pay');
        let da = getNumberValue('DA');
        let hra = getNumberValue('HRA');
        let medical = getNumberValue('medical');
        let ta = getNumberValue('TA');
        let specialPay = getNumberValue('special_pay');
        let arrears = getNumberValue('arrears');

        let totalEarnings = basePay + gradePay + da + hra + medical + ta + specialPay + arrears;

        // Deductions
        let epf = getNumberValue('epf');
        let it = getNumberValue('it');
        let bondAmount = getNumberValue('bond_amount');
        let leaveDays = getNumberValue('leave_days_lwp');

        // Calculate Leave Deductions
        let selectedMonth = document.getElementById('salary-month').value;
        let selectedYear = document.getElementById('salary-year').value;
        let monthNumber = new Date(Date.parse(selectedMonth + " 1, 2020")).getMonth();
        let totalDays = new Date(selectedYear, monthNumber + 1, 0).getDate();
        let perDayPay = basePay / totalDays;
        let lwpDeduction = Math.round(perDayPay * leaveDays);

        // Update LWP deduction field
        document.getElementById('lwp_deduction').value = lwpDeduction;

        let totalDeductions = epf + it + bondAmount + lwpDeduction;

        // Final Net Salary
        let netEarning = totalEarnings - totalDeductions;
        document.getElementById('netEarning').innerText = netEarning.toFixed(2);
    }

    // Add event listeners to all relevant fields
    ['base_pay', 'grade_pay', 'DA', 'HRA', 'medical', 'TA', 'special_pay', 'arrears',
     'epf', 'it', 'bond_amount', 'leave_days_lwp', 'salary-month', 'salary-year'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', calculateAllSalaryFields);
            el.addEventListener('change', calculateAllSalaryFields);
        }
    });
</script>



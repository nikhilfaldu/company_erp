@extends('layouts.app')
@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-9">
                    <h1>Passbook</h1>
                </div>
            </div>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <!-- /.card-header -->
                        <div class="card-body">
                            <h3 class="box-title popup-title m-0">Filter Passbook Data</h3>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><b>From Date</b></label>
                                        <input class="form-control" placeholder="Select From Date" name="start_date"
                                            type="text" readonly id="start_date">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><b>To Date</b></label>
                                        <input class="form-control" placeholder="Select To Date" name="end_date"
                                            type="text" readonly id="end_date">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label><b>Source</b></label>
                                        <select id="source" class="form-control select2" multiple>
                                            <option value="Fees">Fees</option>
                                            <option value="Form Fee">Form Fee</option>
                                            <option value="Admission Fee">Admission Fee</option>
                                            <option value="Salary">Salary</option>
                                            @foreach ($expenseTypes as $value)
                                                <option value="Expense - {{ $value->expense_type }}">Expense - {{ $value->expense_type }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Payment Mode *</label>
                                        <select id="payment_mode" multiple class="form-control select2" name="payment_mode">
                                            <option value="{{config('constants.PAYMENT_MODE.CASH')}}">{{config('constants.PAYMENT_MODE.CASH')}}</option>
                                            <option value="{{config('constants.PAYMENT_MODE.ONLINE')}}">{{config('constants.PAYMENT_MODE.ONLINE')}}</option>
                                            <option value="{{config('constants.PAYMENT_MODE.CHEQUE')}}">{{config('constants.PAYMENT_MODE.CHEQUE')}}</option>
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
                <div class="col-12 col-sm-2 col-md-6">
                    <div class="info-box bg-light">
                        <div class="info-box-content">
                            <span class="info-box-text text-center text-muted">Total Credited</span>
                            <span class="info-box-number text-center text-muted mb-0"><span
                                    class="badge badge-success totalcredit" style="font-size: 20px"></span></span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-2 col-md-6">
                    <div class="info-box bg-light">
                        <div class="info-box-content">
                            <span class="info-box-text text-center text-muted">Total Debited</span>
                            <span class="info-box-number text-center text-muted mb-0"><span
                                    class="badge badge-danger totaldebit" style="font-size: 20px"></span></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="generate-buttons">
                                @can('export passbook data')
                                    <button class="btn btn-dark exportData"><i class="fa fa-file-excel"></i> &nbsp;
                                        Export</button>
                                @endcan
                            </div>
                            <table id="passbook" class="table display  table-striped  table-borderless dt-responsive">
                                <thead>
                                    <tr>
                                        <th>Slips</th>
                                        <th>Name</th>
                                        <th>Source</th>
                                        <th>Credit</th>
                                        <th>Debit</th>
                                        <th>Date</th>
                                        <th>Taken By</th>
                                        <th>Payment Mode</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr class="search-row">
                                        <th>Slips</th>
                                        <th>Name</th>
                                        <th>Source</th>
                                        <th>Credit</th>
                                        <th>Debit</th>
                                        <th>Date</th>
                                        <th>Taken By</th>
                                        <th>Payment Mode</th>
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
    var passbookRoute = {
       index: "{{ route('passbook') }}",
       export: "{{ route('export-passbook') }}",
   };
</script>
<script src="{{ asset(mix('js/page-level-js/Passbook/index.js')) }}"></script>
@endsection

@extends('layouts.app')
@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12 main-title-flex">
                    <h1>Annual Calendar</h1>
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
                            <div id="CalendarContent">
                                <div class="row">
                                    <div class="col-md-8"></div>
                                    <div class="col-md-4">
                                        @if (Auth::user()->getIsSuperAdmin())
                                            <div class="external-event bg-danger">
                                                <input class="cs" value="1" type="checkbox" checked> Users On
                                                Leaves
                                            </div>
                                            <div class="external-event bg-info">
                                                <input class="cs" value="4" type="checkbox" checked> Birthdays
                                            </div>
                                            <div class="external-event bg-secondary">
                                                <input class="cs" value="5" type="checkbox" checked> Anniversaries
                                            </div>
                                        @else
                                            <div class="external-event bg-secondary">
                                                <input class="cs" value="4" type="checkbox" checked> Birthdays
                                            </div>
                                            <div class="external-event bg-info">
                                                <input class="cs" value="6" type="checkbox" checked> Attendance
                                            </div>
                                        @endif
                                        <div class="external-event bg-success">
                                            <input class="cs" value="2" type="checkbox" checked> Holidays
                                        </div>
                                        <div class="external-event bg-warning">
                                            <input class="cs" value="3" type="checkbox" checked> Events
                                        </div>
                                    </div>
                                </div>
                                <div id='calendar'></div>

                            </div>
                        </div>
                    </div>
                </div>
    </section>
@endsection
@section('scripts')
    <script>
        var calenderRoute = {
            index: '{{ route('calendarjson') }}',
        };
    </script>
    <script src="{{ asset(mix('js/page-level-js/annualCalendar/index.js')) }}"></script>
@endsection

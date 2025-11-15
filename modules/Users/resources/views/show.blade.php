@extends('layouts.app')
@section('css')
    <style>
        .nav-tabs .nav-link {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
        }
    </style>
@endsection
@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-9">
                    <h1>{{ $users->first_name }} {{ $users->last_name }} Details</h1>
                </div>
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </div>
    <section class="content user-details">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="p-2">
                        <ul class="nav nav-tabs nav-justified">
                            <li class="nav-item"><a class="nav-link active" href="#personal" data-toggle="tab">Personal
                                    Details</a></li>
                            <li class="nav-item"><a class="nav-link" href="#about" data-toggle="tab">About</a></li>
                            <li class="nav-item"><a class="nav-link" href="#contact" data-toggle="tab">Contact Details</a>
                            </li>
                            <li class="nav-item"><a class="nav-link" href="#educational" data-toggle="tab">Educational
                                    Details</a></li>
                            <li class="nav-item"><a class="nav-link" href="#professional" data-toggle="tab">Professional
                                    Details</a></li>
                            <li class="nav-item"><a class="nav-link" href="#salary" data-toggle="tab">Salary Details</a>
                            </li>
                            <li class="nav-item"><a class="nav-link" href="#epf" data-toggle="tab">EPF Details</a></li>
                            @can('read document')
                                <li class="nav-item"><a class="nav-link" href="#documents" data-toggle="tab">Documents</a></li>
                            @endcan
                            <li class="nav-item"><a class="nav-link" href="#shifttimings" data-toggle="tab">Shift Timing</a>
                            </li>
                            <li class="nav-item"><a class="nav-link" href="#leavebalance" data-toggle="tab">Leave
                                    Balance</a></li>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content">
                            <!-- Personal Details -->
                            <div class="tab-pane active" id="personal">
                                @include('Users::partials.personal_details', ['users' => $users])
                            </div>

                            <!-- About -->
                            <div class="tab-pane" id="about">
                                @include('Users::partials.about', ['users' => $users])
                            </div>

                            <!-- Contact Details -->
                            <div class="tab-pane" id="contact">
                                @include('Users::partials.contact_details', ['users' => $users])
                            </div>

                            <!-- Educational Details -->
                            <div class="tab-pane" id="educational">
                                @include('Users::partials.educational_details', ['users' => $users])
                            </div>

                            <!-- Professional Details -->
                            <div class="tab-pane" id="professional">
                                @include('Users::partials.professional_details', ['users' => $users])
                            </div>

                            <!-- Salary Details -->
                            <div class="tab-pane" id="salary">
                                @include('Users::partials.salary_details', ['users' => $users])
                            </div>

                            <!-- EPF Details -->
                            <div class="tab-pane" id="epf">
                                @include('Users::partials.epf_details', ['users' => $users])
                            </div>

                            @can('read document')
                                <!-- Document Details -->
                                <div class="tab-pane" id="documents">
                                    @include('Users::partials.documents', [
                                        'users' => $users,
                                        'studentDocuments' => $studentDocuments ?? [],
                                    ])
                                </div>
                            @endcan

                            <div class="tab-pane" id="shifttimings">
                                @include('Users::partials.shifttiming', ['users' => $users])
                            </div>
                            <div class="tab-pane" id="leavebalance">
                                @include('Users::partials.leave_balance', ['users' => $users])
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </section>
    <!-- New Document Modal -->
    <div class="modal" id="newDocumentEntry" tabindex="-1" role="dialog" aria-labelledby="documentModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 id="modeltitle" class="box-title popup-title m-0">Add New Document</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="createContent"></div>
                </div>
            </div>
        </div>
    </div>
    <!-- New User Entry Modal -->
    <div class="modal" id="newUserEntry" tabindex="-1" role="dialog" aria-labelledby="roleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 id="modeltitle" class="box-title popup-title m-0">Add New Entry</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="createContent"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    @if (session()->has('success'))
        <script>
            $(document).ready(function() {
                toastr.success('{{ session()->get('success') }}')
            });
        </script>
    @endif
    <script>
        var leaveBalanceRoute = {
            index: "{{ route('leavebalance.index') }}",
            create: "{{ route('leavebalance.create') }}",
            edit: "{{ route('leavebalance.edit', ':editdid') }}",
            delete: "{{ route('leavebalance.destroy', ':did') }}",
        };
        var documentsRoute = {
            index: "{{ route('documents.index') }}",
            create: "{{ route('documents.create') }}",
            store: "{{ route('documents.store') }}",
            view: "{{ route('inactive-documents.view', ':documentid') }}",
            download: "{{ route('inactive-documents.download', ':documentid') }}",
            delete: "{{ route('inactive-documents.destroy', ':documentid') }}"
        };
    </script>
    <script src="{{ asset(mix('js/page-level-js/users/show.js')) }}"></script>
    <script src="{{ asset(mix('js/page-level-js/documents/index.js')) }}"></script>
    <script src="{{ asset(mix('js/page-level-js/documents/create.js')) }}"></script>
    <script src="{{ asset(mix('js/page-level-js/users/users.js')) }}"></script>

    {!! JsValidator::formRequest('Users\Http\Requests\CreateUserAboutRequest', '#aboutForm') !!}
    {!! JsValidator::formRequest('Users\Http\Requests\CreateUserContact_detailsRequest', '#contactDetailsForm') !!}
    {!! JsValidator::formRequest('Users\Http\Requests\CreateUserEpf_detailsRequest', '#epfDetailsForm') !!}
    {!! JsValidator::formRequest('Users\Http\Requests\CreateUserPersonal_detailsRequest', '#personalDetailsForm') !!}
    {!! JsValidator::formRequest(
        'Users\Http\Requests\CreateUserProfessional_detailsRequest',
        '#updateProfessionalDetails',
    ) !!}
    {!! JsValidator::formRequest('Users\Http\Requests\CreateUserSalary_detailsRequest', '#salaryDetailsForm') !!}
    {!! JsValidator::formRequest('Users\Http\Requests\CreateUserShiftRequest', '#createusersShifts_form') !!}

    <script>
        var i = 1;

        function addRow() {
            i++;
            $('#dynamic_field').append(
                '<tr id="row' + i + '">' +
                '<td><input type="text" name="college_school_name[]" class="form-control name_list" placeholder="Enter School-College Name" /></td>' +
                '<td><input type="text" name="degree[]" class="form-control name_list" placeholder="Enter your Degree" /></td>' +
                '<td><input type="text" name="percentage[]" class="form-control name_list" placeholder="Enter Percentages" /></td>' +
                '<td><input type="text" name="pass_out_year[]" class="form-control name_list" placeholder="Enter Pass Out Year" /></td>' +
                '<td><button type="button" name="remove" id="' + i + '" class="btn btn_remove">❌</button></td>' +
                '</tr>'
            );
        }

        function removeRow(button) {
            var button_id = button.attr("id");
            $('#row' + button_id).remove();
        }

        $("#add").click(addRow);
        $(document).on('click', '.btn_remove', function() {
            removeRow($(this));
        });

        var educationRoute = {
            delete: "{{ route('users.deleteEducationDetail', ':did') }}",
        };

        $(document).on("click", ".deleteEducationEntry", function() {
            var did = $(this).attr("data-deleteeventid");
            var url = educationRoute.delete;
            url = url.replace(":did", did);

            var params = $.extend({}, doAjax_params_default);
            params["url"] = url;
            params["requestType"] = "DELETE";
            params["successCallbackFunction"] = function successCallbackFunction(result) {
                toastr.success(result.success);
                $("#row_" + did).fadeOut(500, function() {
                    $(this).remove();
                });
            };
            var calert = function calert() {
                commonAjax(params);
            };
            commonAlert(calert);
        });

        $(document).on("click", "#addStudentDocument", function() {
            var userId = "{{ $users->id }}";
            var params = $.extend({}, window.doAjax_params_default || {});
            params["url"] = documentsRoute.create + "?user_id=" + userId;
            params["requestType"] = "GET";
            params["successCallbackFunction"] = function(result) {
                $("#modeltitle").html("Add New Document");
                $("#createContent").html(result);
                $("#newDocumentEntry").modal('show');
            };
            params["errorCallbackFunction"] = function(xhr) {
                console.error("AJAX Error:", xhr);
                toastr.error("Failed to load document form: " + (xhr.responseJSON?.message || "Unknown error"));
            };
            (window.commonAjax || commonAjax)(params);
        });

        $(document).on("click", ".deleteDocumentEntry", function() {
            var documentid = $(this).attr("data-documentid");
            var baseUrl = documentsRoute.delete;
            var url = baseUrl.replace(":documentid", documentid);

            var params = $.extend({}, doAjax_params_default);
            params["url"] = url;
            params["requestType"] = "DELETE";
            params["successCallbackFunction"] = function successCallbackFunction(result) {
                toastr.success(result.success);
                table.draw();
            };
            var calert = function calert() {
                commonAjax(params);
            };
            commonAlert(calert);
        });

        window.columns = [{
                data: "action",
                name: "action",
                orderable: false,
                searchable: false
            },
            {
                data: "user_name",
                name: "user_name",
                defaultContent: 'N/A'
            },
            {
                data: "document_name",
                name: "document_name",
                defaultContent: 'N/A'
            },
            {
                data: "file",
                name: "file",
                defaultContent: 'N/A'
            },
            {
                data: "category",
                name: "category",
                defaultContent: 'N/A',
                searchable: false
            },
            {
                data: "description",
                name: "description",
                defaultContent: 'N/A'
            },
            {
                data: "created_by",
                name: "created_by",
                defaultContent: 'N/A'
            }
        ];

        var userId = "{{ $users->id }}";

        window.table = commonDatatable("#studentDocumentsTable", documentsRoute.index, window.columns, function(
            d) {
            d.user_id = userId;
        }, {
            serverSide: true,
            searching: true,
            initComplete: function() {
                this.api().columns().every(function() {
                    var column = this;
                    var title = $(column.header()).text();
                    var input = $(column.footer()).find('input');

                    if (input.length) {
                        input.off('keyup').on('keyup', debounce(function() {
                            var val = $.fn.dataTable.util.escapeRegex($(this)
                                .val());
                            column.search(val ? val : '', true, false).draw();
                        }, 300));
                    }
                });
            }
        });

        var leaveBalanceUserId = "{{ $users->id }}";

        if (!$.fn.DataTable.isDataTable('#leavebalance_table')) {
            window.leaveTable = commonDatatable("#leavebalance_table", leaveBalanceRoute.index, [{
                    data: "action",
                    name: "action",
                    orderable: false,
                    searchable: false
                },
                {
                    data: "user_name",
                    name: "user_name"
                },
                {
                    data: "for_year",
                    name: "for_year"
                },
                {
                    data: "leave_name",
                    name: "leave_name"
                },
                {
                    data: "balance",
                    name: "leave_balance"
                }
            ], function(d) {
                d.user_id = leaveBalanceUserId;
            }, {
                serverSide: true,
                searching: true,
                initComplete: function() {
                    this.api().columns().every(function() {
                        var column = this;
                        var title = $(column.header()).text();
                        var input = $(column.footer()).find('input');
                        if (input.length) {
                            input.off('keyup').on('keyup', debounce(function() {
                                var val = $.fn.dataTable.util.escapeRegex($(this).val());
                                column.search(val ? val : '', true, false).draw();
                            }, 300));
                        }
                    });
                }
            });
        }
    </script>
@endsection

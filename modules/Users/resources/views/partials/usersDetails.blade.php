<h5> <strong>User Details for : </strong> {{ $user->first_name ?? 'No First Name' }}
    {{ $user->last_name ?? 'No Last Name' }} </h5>

@if ($userDetail->isNotEmpty())
    @php $detail = $userDetail->first(); @endphp

    <!-- Personal Information -->
    <h4 class="mt-3 mb-3">Personal Information</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-grey-contrast">
            <tbody>
                <tr>
                    <th>Short Name</th>
                    <td>{{ $detail->short_name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Father's Name</th>
                    <td>{{ $detail->father_name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Mother's Name</th>
                    <td>{{ $detail->mother_name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Marital Status</th>
                    <td>{{ $detail->marital_status ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Spouse Name</th>
                    <td>{{ $detail->spouse_name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Gender</th>
                    <td>{{ $detail->gender ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Date of Birth</th>
                    <td>{{ $detail->date_of_birth ? date('d-M-Y', strtotime($detail->date_of_birth)) : 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Present Address</th>
                    <td>{{ $detail->present_address ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Permanent Address</th>
                    <td>{{ $detail->permanent_address ?? 'N/A' }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Employment Information -->
    <h4 class="mt-4 mb-3">Employment Details</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-grey-contrast">
            <tbody>
                <tr>
                    <th>Designation</th>
                    <td>{{ $detail->designation ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Joining Date</th>
                    <td>{{ $detail->joining_date ? date('d-M-Y', strtotime($detail->joining_date)) : 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Current Activity</th>
                    <td>{{ $detail->current_activity ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Other Experience</th>
                    <td>{{ $detail->other_experience ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Staff Code</th>
                    <td>{{ $detail->staff_code ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>School Time</th>
                    <td>{{ $detail->school_time ?? 'N/A' }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Bank & Salary Details -->
    <h4 class="mt-4 mb-3">Bank & Salary Details</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-grey-contrast">
            <tbody>
                <tr>
                    <th>Bank Name</th>
                    <td>{{ $detail->bank ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Bank Branch</th>
                    <td>{{ $detail->bank_branch ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Bank A/C Number</th>
                    <td>{{ $detail->bank_ac_number ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>IFSC Code</th>
                    <td>{{ $detail->ifsc_code ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Name as per Bank</th>
                    <td>{{ $detail->name_as_per_bank_account ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Salary</th>
                    <td>{{ $detail->salary ? '₹' . number_format($detail->salary, 2) : 'N/A' }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Identification & EPF -->
    <h4 class="mt-4 mb-3">Identification & EPF Details</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-grey-contrast">
            <tbody>
                <tr>
                    <th>PAN Number</th>
                    <td>{{ $detail->pan_number ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Aadhar Number</th>
                    <td>{{ $detail->aadhar_number ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>EPF Number</th>
                    <td>{{ $detail->epf_number ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>EPF Join Date</th>
                    <td>{{ $detail->epf_join_date ? date('d-M-Y', strtotime($detail->epf_join_date)) : 'N/A' }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Nominee Details -->
    <h4 class="mt-4 mb-3">Nominee Details</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-grey-contrast">
            <tbody>
                <tr>
                    <th>Nominee Name</th>
                    <td>{{ $detail->nominee_name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Nominee Relation</th>
                    <td>{{ $detail->nominee_relation ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Nominee DOB</th>
                    <td>{{ $detail->nominee_dob ? date('d-M-Y', strtotime($detail->nominee_dob)) : 'N/A' }}</td>
                </tr>
            </tbody>
        </table>
    </div>
@else
    <p class="text-muted">No user detail data found.</p>
@endif

<!-- Education Details -->
<h4 class="mt-4 mb-3">Education Details</h4>
<div class="table-responsive">
    @if ($userEducationalDetails->isNotEmpty())
        <table class="table table-bordered table-striped table-grey-contrast">
            <thead>
                <tr>
                    <th>School/College</th>
                    <th>Degree</th>
                    <th>Percentage</th>
                    <th>Pass-out Year</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($userEducationalDetails as $edu)
                    <tr>
                        <td>{{ $edu->college_school_name ?? 'N/A' }}</td>
                        <td>{{ $edu->degree ?? 'N/A' }}</td>
                        <td>{{ $edu->percentage ?? 'N/A' }}</td>
                        <td>{{ $edu->pass_out_year ?? 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="text-muted">No educational records available.</p>
    @endif

    <!-- Inactive User Details -->
    <h4 class="mt-4 mb-3">Inactive User Details</h4>
    <div class="table-responsive">
        @if ($userInactiveDetails)
            <table class="table table-bordered table-grey-contrast">
                <tbody>
                    <tr>
                        <th>Last Working Day</th>
                        <td>{{ $userInactiveDetails->last_working_day ? date('d-M-Y', strtotime($userInactiveDetails->last_working_day)) : 'N/A' }}
                        </td>
                    </tr>
                    <tr>
                        <th>Notice Period Served</th>
                        <td>{{ $userInactiveDetails->notice_period_served ? 'Yes' : 'No' }}</td>
                    </tr>
                    <tr>
                        <th>Notice Period Days</th>
                        <td>{{ $userInactiveDetails->notice_period_days ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Resignation Reason</th>
                        <td>{{ $userInactiveDetails->resignation_reason ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Other Reason Text</th>
                        <td>{{ $userInactiveDetails->other_reason_text ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Termination Reason</th>
                        <td>{{ $userInactiveDetails->termination_reason ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Handover Completed</th>
                        <td>{{ $userInactiveDetails->handover_completed ? 'Yes' : 'No' }}</td>
                    </tr>
                </tbody>
            </table>

            <!-- Uploaded Documents -->
            <h5 class="mt-4 mb-3">Inactive User Uploaded Documents</h5>
            @if ($userInactiveDetails->inactiveDocuments->isNotEmpty())
                <table class="table table-bordered table-striped table-grey-contrast">
                    <thead>
                        <tr>
                            <th>File Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($userInactiveDetails->inactiveDocuments as $document)
                            <tr>
                                <td>{{ basename($document->upload_file) }}</td>
                                <td>
                                    <a href="{{ asset($document->upload_file) }}" target="_blank"
                                        class="btn btn-sm btn-primary">View</a>
                                    <a href="{{ asset($document->upload_file) }}" download
                                        class="btn btn-sm btn-secondary">Download</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted">No documents uploaded.</p>
            @endif
        @else
            <p class="text-muted">No inactive user details found.</p>
        @endif
    </div>
</div>

<!-- Table Styling -->
<style>
    .table-grey-contrast th {
        background-color: #343a40 !important;
        color: #ffffff !important;
        font-weight: bold !important;
    }

    .table-grey-contrast td {
        background-color: #f5f6f7 !important;
        color: #000 !important;
    }

    .table-grey-contrast tr:nth-child(even) td {
        background-color: #f9fafb !important;
    }

    .table-grey-contrast {
        border-collapse: collapse !important;
        border-radius: 8px !important;
        overflow: hidden !important;
    }
</style>

<h5> <strong>Career Details for : </strong>  {{ $career->first_name ?? 'No First Name' }} {{ $career->middle_name ?? 'No Middle Name' }} {{ $career->last_name ?? 'No Last Name' }}</h5>

<h4 class="mt-3 mb-3">Career Information</h4>
<div class="table-responsive">
    <table class="table table-bordered table-grey-contrast">
        <tbody>
            <tr>
                <th style="width: 30%;">Full Name</th>
                <td>{{ $career->first_name ?? 'N/A' }} {{ $career->middle_name ?? '' }} {{ $career->last_name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $career->email ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Contact Number</th>
                <td>{{ $career->contact_number ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Job Title</th>
                <td>{{ $career->title ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ $career->status ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Address</th>
                <td>{{ $career->address ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Date of Birth</th>
                <td>{{ $career->date_of_birth ? date('d-M-Y', strtotime($career->date_of_birth)) : 'N/A' }}</td>
            </tr>
            <tr>
                <th>Marital Status</th>
                <td>{{ $career->marital_status ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Qualification</th>
                <td>{{ $career->qualification ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Specialization</th>
                <td>{{ $career->specialization ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Hobbies</th>
                <td>{{ $career->hobbies ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Current Salary</th>
                <td>{{ $career->current_salary ? '₹' . number_format($career->current_salary, 2) : 'N/A' }}</td>
            </tr>
            <tr>
                <th>Expected Salary</th>
                <td>{{ $career->expected_salary ? '₹' . number_format($career->expected_salary, 2) : 'N/A' }}</td>
            </tr>
            <tr>
                <th>Application Date</th>
                <td>{{ $career->date ? date('d-M-Y', strtotime($career->date)) : 'N/A' }}</td>
            </tr>
            <tr>
                <th>Message</th>
                <td>{{ $career->message ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Uploaded File</th>
                <td>
                    @if($career->upload_file)
                        <a href="{{ asset('storage/careers/' . basename($career->upload_file)) }}" target="_blank" class="text-primary">View File</a>
                    @else
                        N/A
                    @endif
                </td>
            </tr>
            <tr>
                <th>Created At</th>
                <td>{{ $career->created_at ? date('d-M-Y h:i A', strtotime($career->created_at)) : 'N/A' }}</td>
            </tr>
        </tbody>
    </table>
</div>

<!-- Experience Details -->
<h4 class="mt-3 mb-3">Experience Details</h4>
<div class="table-responsive">
    @if($experienceDetails->isNotEmpty()) 
        <table class="table table-bordered table-striped table-grey-contrast">
            <thead>
                <tr>
                    <th>Work Experience</th>
                    <th>Previous Company</th>
                    <th>Start Duration</th>
                    <th>End Duration</th>
                    <th>Designation</th>
                </tr>
            </thead>
            <tbody>
                @foreach($experienceDetails as $experience)
                    <tr>
                        <td>{{ $experience->work_experience ?? 'N/A' }}</td>
                        <td>{{ $experience->previous_company ?? 'N/A' }}</td>
                        <td>{{ $experience->start_duration ? date('d-M-Y', strtotime($experience->start_duration)) : 'N/A' }}</td>
                        <td>{{ $experience->end_duration ? date('d-M-Y', strtotime($experience->end_duration)) : 'N/A' }}</td>
                        <td>{{ $experience->designation ?? 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="text-muted">No experience details available.</p>
    @endif
</div>

<!-- Follow-ups -->
<h4 class="mt-3 mb-3">Follow-ups</h4>
<div class="table-responsive">
    @if($followups->isNotEmpty())
        <table class="table table-bordered table-striped table-grey-contrast">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Created By</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($followups as $followup)
                    <tr>
                        <td>{{ $followup->date ? date('d-M-Y', strtotime($followup->date)) : 'N/A' }}</td>
                        <td>{{ $followup->time ?? 'N/A' }}</td>
                        <td>{{ $followup->status ?? 'N/A' }}</td>
                        <td>{{ $followup->created_by ?? 'N/A' }}</td>
                        <td>{{ $followup->created_at ? date('d-M-Y h:i A', strtotime($followup->created_at)) : 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="text-muted">No follow-ups available.</p>
    @endif
</div>

<!-- Status History -->
<h4 class="mt-3 mb-3">Status History</h4>
<div class="table-responsive">
    @if($statusHistory->isNotEmpty())
        <table class="table table-bordered table-striped table-grey-contrast">
            <thead>
                <tr>
                    <th>Status</th>
                    <th>Created By</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($statusHistory as $status)
                    <tr>
                        <td>{{ $status->status ?? 'N/A' }}</td>
                        <td>{{ $status->created_by ?? 'N/A' }}</td>
                        <td>{{ $status->created_at ? date('d-M-Y h:i A', strtotime($status->created_at)) : 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="text-muted">No status history available.</p>
    @endif
</div>

<style>
    .table-grey-contrast th {
        background-color: #343a40 !important;
        color: #ffffff !important;
        font-weight: bold !important;
    }

    .table-grey-contrast td {
        background-color: #f5f6f7 !important;  /* lighter than #e9ecef */
        color: #000 !important;
    }

    .table-grey-contrast tr:nth-child(even) td {
        background-color: #f9fafb !important; /* lighter than #f1f3f5 */
    }

    .table-grey-contrast {
        border-collapse: collapse !important;
        border-radius: 8px !important;
        overflow: hidden !important;
    }
</style>

<table>
    <thead>
        <tr>
            <th><b>Name</b></th>
            <th><b>Leave Date</b></th>
            <th><b>Total Days</b></th>
            <th><b>Reason</b></th>
            <th><b>Leave Type</b></th>
            <th><b>First Leave Approver</b></th>
            <th><b>First Leave Status</b></th>
            <th><b>Second Leave Status</b></th>
            <th><b>Final Status</b></th>
            <th><b>Created At</b></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($datas as $ld)
            <tr>
                <td>{{ $ld->createdby->name }}</td>
                <td>{{ $ld->leave_date }}</td>
                <td>{{ $ld->total_days }}</td>
                <td>{{ $ld->reason }}</td>
                <td>{{ $ld->leave_type->leave_name }}</td>
                <td>{{ $ld->first_leave_approver_name }}</td>
                <td>{{ $ld->first_leave_status }}</td>
                <td>{{ $ld->second_leave_status }}</td>
                <td>{{ $ld->final_status }}</td>
                <td>{{ $ld->created_at }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

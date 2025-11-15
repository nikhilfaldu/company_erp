<table>
    <thead>
        <tr>
            <th><b>ID</b></th>
            <th><b>Enquiry Date</b></th>
            <th><b>Student Name</b></th>
            <th><b>Type</b></th>
            <th><b>Contact No</b></th>
            <th><b>Email</b></th>
            <th><b>School Name</b></th>
            <th><b>Class Name</b></th>
            <th><b>Address</b></th>
            <th><b>Comment</b></th>
            <th><b>Status</b></th>
            <th><b>Follow Ups</b></th>
            <th><b>Created At</b></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($datas as $data)
            <tr>
                <td>{{ $data->id }}</td>
                <td>{{ date('d-M-Y h:i A', strtotime($data->created_at)) }}</td>
                <td>{{ $data->full_name }}</td>
                <td>{{ $data->type }}</td>
                <td>{{ $data->contact_number }}</td>
                <td>{{ $data->email }}</td>
                <td>{{ $data->school_name }}</td>
                <td>{{ $data->class_name }}</td>
                <td>{{ $data->address }}</td>
                <td>{{ $data->comment }}</td>
                <td>{{ $data->status }}</td>
                <td>
                    @foreach ($data->enquiryFollowups as $followup) 
                        <p><b>Notes:</b> {{ $followup->notes }}</p>
                        <p><b>Date & Time:</b> {{ $followup->date }} - {{ $followup->time }}</p>
                        <p><b>Created By:</b> {{ $followup->created_by }}</p>
                        <p><b>Updated By:</b> {{ $followup->updated_by }}</p>
                        <p><b>Status:</b> {{ $followup->status }}</p>
                        <hr>
                    @endforeach
                </td>
                <td>{{ $data->created_at }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
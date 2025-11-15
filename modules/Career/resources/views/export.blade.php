<table>
    <thead>
        <tr>
            <th><b>ID</b></th>
            <th><b>First Name</b></th>
            <th><b>Middle Name</b></th>
            <th><b>Last Name</b></th>
            <th><b>Contact No</b></th>
            <th><b>Email</b></th>
            <th><b>Date</b></th>
            <th><b>Title</b></th>
            <th><b>Upload File</b></th>
            <th><b>Message</b></th>
            <th><b>Status</b></th>
            <th><b>Address</b></th>
            <th><b>Date of Birth</b></th>
            <th><b>Marital Status</b></th>
            <th><b>Qualification</b></th>
            <th><b>Specialization</b></th>
            <th><b>Hobbies</b></th>
            <th><b>Expected Salary</b></th>
            <th><b>Created At</b></th>
            <th><b>Updated At</b></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($datas as $data)
            <tr>
                <td>{{ $data->id }}</td>
                <td>{{ $data->first_name }}</td>
                <td>{{ $data->middle_name }}</td>
                <td>{{ $data->last_name }}</td>
                <td>{{ $data->contact_number }}</td>
                <td>{{ $data->email }}</td>
                <td>{{ $data->date }}</td>
                <td>{{ $data->title }}</td>
                <td>
                    @if(!empty($data->upload_file))
                        <a href="{{ asset('uploads/' . $data->upload_file) }}" target="_blank">Download</a>
                    @else
                        N/A
                    @endif
                </td>
                <td>{{ $data->message }}</td>
                <td>{{ $data->status }}</td>
                <td>{{ $data->address }}</td>
                <td>{{ $data->date_of_birth }}</td>
                <td>{{ $data->marital_status }}</td>
                <td>{{ $data->qualification }}</td>
                <td>{{ $data->specialization }}</td>
                <td>{{ $data->hobbies }}</td>
                <td>{{ $data->expected_salary }}</td>
                <td>{{ $data->created_at }}</td>
                <td>{{ $data->updated_at }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

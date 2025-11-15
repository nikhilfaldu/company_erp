<table>
    <thead>
        <tr>
            <th><b>ID</b></th>
            <th><b>First Name</b></th>
            <th><b>Last Name</b></th>
            <th><b>Email</b></th>
            <th><b>Phone</b></th>
            <th><b>School Name</b></th>
            <th><b>Students Strength</b></th>
            <th><b>City</b></th>
            <th><b>Message</b></th>
            <th><b>Created At</b></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($datas as $data)
            <tr>
                <td>{{ $data->id }}</td>
                <td>{{ $data->first_name }}</td>
                <td>{{ $data->last_name }}</td>
                <td>{{ $data->email }}</td>
                <td>{{ $data->phone }}</td>
                <td>{{ $data->school_name }}</td>
                <td>{{ $data->students_strength }}</td>
                <td>{{ $data->city }}</td>
                <td>{{ $data->about }}</td>
                <td>{{ $data->created_at }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
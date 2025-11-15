<table >
    <thead>
        <tr>
            <th><b>ID</b></th>
            <th><b>Employee name</b></th>
            <th><b>Salary</b></th>
            <th><b>Effective Date</b></th>
            <th><b>Description</b></th>
            <th><b>Created At</b></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($datas as $data)
            <tr>
                <td>{{ $data->id }}</td>
                <td>{{ $data->salary_users->name }}</td>
                <td>{{ $data->salary }}</td>
                <td>{{ $data->effective_date }}</td>
                <td>{{ $data->description }}</td>
                <td>{{ $data->created_at }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

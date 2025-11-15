<table >
    <thead>
        <tr>
            <th><b>ID</b></th>
            <th><b>Employee name</b></th>
            <th><b>Year</b></th>
            <th><b>CL</b></th>
            <th><b>RH</b></th>
            <th><b>Created At</b></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($datas as $data)
            <tr>
                <td>{{ $data->id }}</td>
                <td>{{ $data->user_name }}</td>
                <td>{{ $data->for_year }}</td>
                <td>{{ $data->cl }}</td>
                <td>{{ $data->rh }}</td>
                <td>{{ $data->created_at }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

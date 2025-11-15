<table></table><table >
    <thead>
        <tr>
            <th><b>ID</b></th>
            <th><b>Holiday Name</b></th>
            <th><b>Holiday Date</b></th>
            <th><b>Created At</b></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($datas as $data)
            <tr>
                <td>{{ $data->id }}</td>
                <td>{{ $data->event_name }}</td>
                <td>{{ date_formatter($data->date) }}</td>
                <td>{{ $data->created_at }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

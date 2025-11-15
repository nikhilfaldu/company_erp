<table>
    <thead>
        <tr>
            <th><b>Student Name</b></th>
            <th><b>Source</b></th>
            <th><b>Credit</b></th>
            <th><b>Debit</b></th>
            <th><b>Date</b></th>
            <th><b>Taken By</b></th>
            <th><b>Payment Mode</b></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($datas as $data)
            <tr>
                <td>{{ $data->name }}</td>
                <td>{{ $data->source }}</td>
                <td>{{ $data->credit ?? 0 }}</td>
                <td>{{ $data->debit ?? 0 }}</td>
                <td>{{ date_formatter($data->date) }}</td>
                <td>{{ $data->taken_by }}</td>
                <td>{{ $data->payment_mode }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

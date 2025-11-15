<table>
    <thead>
        <tr>
            <th><b>Expense Type</b></th>
            <th><b>Remarks</b></th>
            <th><b>Created By</b></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($datas as $data)
            <tr>
                <td>{{ $data->expense_type }}</td>
                <td>{{ $data->remarks }}</td>
                <td>{{ $data->created_at }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

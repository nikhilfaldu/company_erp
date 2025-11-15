<table>
    <thead>
        <tr>
            <th><b>Supplier Name</b></th>
            <th><b>Contact No 1</b></th>
            <th><b>Contact No 2</b></th>
            <th><b>Email</b></th>
            <th><b>Address</b></th>
            <th><b>Remarks</b></th>
            <th><b>Supply Items</b></th>
            <th><b>Created By</b></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($datas as $data)
            <tr>
                <td>{{ $data->supplier_name }}</td>
                <td>{{ $data->contact_no_1 }}</td>
                <td>{{ $data->contact_no_2 }}</td>
                <td>{{ $data->email }}</td>
                <td>{{ $data->address }}</td>
                <td>{{ $data->remarks }}</td>
                <td>{{ $data->supply_items }}</td>
                <td>{{ $data->created_by_name }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<table></table><table >
    <thead>
        <tr>
            <th><b>ID</b></th>
            <th><b>Invoice Date</b></th>
            <th><b>Company Name</b></th>
            <th><b>Company Address</b></th>
            <th><b>State</b></th>
            <th><b>GST No</b></th>
            <th><b>Pan No</b></th>
            <th><b>Created At</b></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($datas as $data)
            <tr>
                <td>{{ $data->id }}</td>
                <td>{{ date_formatter($data->invoice_date) }}</td>
                <td>{{ $data->company_name }}</td>
                <td>{{ $data->company_address }}</td>
                <td>{{ $data->state }}</td>
                <td>{{ $data->gst_no }}</td>
                <td>{{ $data->pan_no }}</td>
                <td>{{ $data->created_at }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

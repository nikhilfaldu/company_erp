<table>
    <thead>
        <tr>
            <th><b>Expense Type Name</b></th>
            <th><b>Supplier Name</b></th>
            <th><b>Invoice No</b></th>
            <th><b>Payment Date</b></th>
            <th><b>Credit Amount</b></th>
            <th><b>Debit Amount</b></th>
            <th><b>Description</b></th>
            <th><b>Created By Name</b></th>
            <th><b>Payment Mode/b></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($datas as $data)
            <tr>
                <td>{{ $data->expense_type_name }}</td>
                <td>{{ $data->supplier_name }}</td>
                <td>{{ $data->invoice_no }}</td>
                <td>{{ $data->payment_date }}</td>
                <td>{{ $data->credit_amount }}</td>
                <td>{{ $data->debit_amount }}</td>
                <td>{{ $data->description }}</td>
                <td>{{ $data->created_by_name }}</td>
                <td>{{ $data->payment_mode }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<h1>Medicine List</h1>

<table width="100%" border="1" cellspacing="0" cellpadding="8">
    <thead>
        <tr>
            <th>ID</th>
            <th>Medicine Name</th>
            <th>Generic Name</th>
            <th>Category</th>
            <th>Quantity</th>
            <th>Expire Date</th>
            <th>Price</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        @foreach($medicines as $medicine)
            <tr>
                <td>{{ $medicine->id }}</td>
                <td>{{ $medicine->medicine_name }}</td>
                <td>{{ $medicine->generic_name }}</td>
                <td>{{ $medicine->category }}</td>
                <td>{{ $medicine->qty }}</td>
                <td>{{ $medicine->expire_date }}</td>
                <td>{{ $medicine->price }}</td>
                <td>{{ $medicine->status }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

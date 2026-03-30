{{-- <!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Transport Document (DDT)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #eee;
        }
    </style>
</head>

<body>
    <h2>Transport Document (DDT) #{{ $doc->id }}</h2>
    <p><strong>Client ID:</strong> {{ $doc->client_id }}</p>
    <p><strong>Delivery Address:</strong> {{ $doc->delivery_address }}</p>
    <p><strong>Reason:</strong> {{ $doc->reason }}</p>
    <p><strong>Warehouse ID:</strong> {{ $doc->warehouse_id }}</p>
    <p><strong>Notes:</strong> {{ $doc->notes }}</p>
    <p><strong>Status:</strong> {{ $doc->status }}</p>
    <p><strong>Departure Temperature:</strong> {{ $doc->departure_temperature }}</p>
    <h3>Products</h3>
    
    <table style="width: 100%;max-width: 500pxs; border-collapse: collapse;">
        <thead>
            <tr>
                <th>Item Code</th>
                <th>Description</th>
                <th>Quantity</th>
                <th>Batch Number</th>
                <th>Expiration Date</th>
                <th>Weight</th>
                <th>Packages</th>
                <th>Packaging Type</th>
                <th>Departure Temp</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($doc->products as $product)
            <tr>
                <td>{{ $product->name ?? '-' }}</td>
                <td>{{ $product->pivot->item_code ?? '-' }}</td>
                <td>{{ $product->pivot->description ?? '-' }}</td>
                <td>{{ $product->pivot->quantity ?? '-' }}</td>
                <td>{{ $product->pivot->batch_number ?? '-' }}</td>
                <td>{{ $product->pivot->expiration_date ?? '-' }}</td>
                <td>{{ $product->pivot->weight ?? '-' }}</td>
                <td>{{ $product->pivot->num_packages ?? '-' }}</td>
                <td>{{ $product->pivot->packaging_type ?? '-' }}</td>
                <td>{{ $product->pivot->departure_temperature ?? '-' }}</td>
                <td>{{ $product->pivot->notes ?? '-' }}</td>
            </tr>
        @endforeach

        </tbody>
    </table>
</body>

</html> --}}


<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Transport Document (DDT)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 20px;
        }

        table {
            width: 100%;
            table-layout: fixed; /* Force columns to shrink */
            border-collapse: collapse;
            word-wrap: break-word;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 4px 6px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #eee;
            font-weight: bold;
        }

        td {
            font-size: 10px;
        }

        /* Prevent breaking layout on long text */
        td, th {
            word-break: break-word;
        }

        h2, h3 {
            margin-bottom: 5px;
        }

        p {
            margin: 2px 0;
        }
    </style>
</head>

<body>
    <h2>Transport Document (DDT) #{{ $doc->id }}</h2>

<p><strong>DDT Number:</strong> {{ $doc->ddt_number }}</p>
<p><strong>DDT Date:</strong> {{ $doc->ddt_date }}</p>
<p><strong>Entry DDT References:</strong> {{ $doc->entry_ddt_references }}</p>
{{-- <p><strong>Product Type:</strong> {{ $doc->product_type }}</p> --}}
<p><strong>Pallet Number:</strong> {{ $doc->pallet_number }}</p>
<p><strong>Format:</strong> {{ $doc->format }}</p>

<p><strong>Client ID:</strong> {{ $doc->client_id }}</p>
<p><strong>Delivery Address:</strong> {{ $doc->delivery_address }}</p>
<p><strong>Reason:</strong> {{ $doc->reason }}</p>
<p><strong>Warehouse ID:</strong> {{ $doc->warehouse_id }}</p>
<p><strong>Notes:</strong> {{ $doc->notes }}</p>
<p><strong>Status:</strong> {{ $doc->status }}</p>
<p><strong>Departure Temperature:</strong> {{ $doc->departure_temperature }}</p>

    <h3>Products</h3>

    <table>
        <thead>
            <tr>
                {{-- <th>Item Code</th> --}}
                <th>Name</th>
                {{-- <th>Description</th> --}}
                <th>Quantity_kg</th>
                <th>Num Colli</th>
                <th>Batch Number</th>
                <th>Expiration Date</th>
                {{-- <th>Weight</th> --}}
                <th>Packages</th>
                <th>Packaging Type</th>
                {{-- <th>Departure Temp</th> --}}
                <th> Delivered Notes</th>
                {{-- <th>Prepared?</th> --}}
                {{-- <th>Preparation Notes</th> --}}
               
                
            </tr>
        </thead>
        <tbody>
           
            @foreach ($products as $product)
            <tr>

                <td>{{ $product->name ?? $product->pivot->name ?? '-' }}</td>
                {{-- <td>{{ $product->description ?? $product->pivot->description ?? '-' }}</td> --}}
                <td>{{ $product->quantity_kg ?? $product->pivot->quantity_kg ?? '-' }}</td>
                <td>{{ $product->num_colli ?? $product->pivot->num_colli ?? '-' }}</td>
                <td>{{ $product->batch_number ?? $product->pivot->batch_number ?? '-' }}</td>
                <td>{{ $product->expiration_date ?? $product->pivot->expiration_date ?? '-' }}</td>
                {{-- <td>{{ $product->weight ?? $product->pivot->weight ?? '-' }}</td> --}}
                <td>{{ $product->num_packages ?? $product->pivot->num_packages ?? '-' }}</td>
                <td>{{ $product->packaging_type ?? $product->pivot->packaging_type ?? '-' }}</td>
                {{-- <td>{{ $product->departure_temperature ?? $product->pivot->departure_temperature ?? '-' }}</td>
               --}}
               <td>{{ $product->notes ?? $product->pivot->notes ?? '-' }}</td>
                 {{-- <td>{{ $product->preparation_notes ?? $product->pivot->preparation_notes ?? '-' }}</td> --}}
               
                
                
                
                
                {{-- <td>{{ $product->is_prepared ?? $product->pivot->is_prepared ?? '-' }}</td> --}}

                 {{-- <td>
                    @php
                        $is_prepared = $product->is_prepared ?? $product->pivot->is_prepared ?? false;
                    @endphp
                    {{ $is_prepared ? 'Yes' : 'No' }}
                </td> --}}
               
                
            </tr>
            @endforeach
        </tbody>
    </table>

    <h3>Signatures</h3>
    <table>
        <thead>
            <tr>
                <th>Role</th>
                <th>Signature</th>
                <th>Signed At</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            {{-- @dd($signatures); --}}
            @foreach ($signatures as $sig)
            <tr>
                <td>{{ ucfirst($sig->role) }}</td>
                <td>
                    @if($sig->signature_path)
                        <img src="{{ public_path('storage/' . $sig->signature_path) }}" alt="Signature" style="max-width:100px;max-height:60px;" />
                    @else
                        -
                    @endif
                </td>
                <td>{{ $sig->signed_at ?? '-' }}</td>
                <td>{{ $sig->notes ?? '-' }}</td>
             </tr>
            @endforeach
        </tbody>
    </table>

    <h3>Workflow Status</h3>
    <ul>
        <li><strong>Delivery Status:</strong> {{ $doc->status === 'delivered' ? 'Delivered' : 'Not delivered' }}</li>
        <li><strong>Archive Status:</strong> {{ $doc->status === 'archived' ? 'Archived' : 'Active' }}</li>
    </ul>
</body>

</html>

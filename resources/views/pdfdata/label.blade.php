<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Package Label</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; }
        .label { border: 2px dashed #333; padding: 20px; width: 350px; }
        .barcode { margin-top: 20px; text-align: center; }
    </style>
</head>
<body>
    <div class="label">
        <strong>DDT #:</strong> {{ $product->transportDocument->id }}<br>
        <strong>Client ID:</strong> {{ $product->transportDocument->client_id }}<br>
        <strong>Item Code:</strong> {{ $product->item_code }}<br>
        <strong>Description:</strong> {{ $product->description }}<br>
        <strong>Batch:</strong> {{ $product->batch_number }}<br>
        <strong>Expiration:</strong> {{ $product->expiration_date }}<br>
        <strong>Quantity:</strong> {{ $product->quantity }}<br>
        <strong>Packages:</strong> {{ $product->num_packages }}<br>
        <strong>Packaging Type:</strong> {{ $product->packaging_type }}<br>
        <strong>Departure Temp:</strong> {{ $product->departure_temperature }}<br>
        <div class="barcode">
            <span>[Barcode Here]</span>
        </div>
    </div>
</body>
</html> 
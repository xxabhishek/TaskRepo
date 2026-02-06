<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Product Details - {{ $product->name }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .brand-image { max-width: 100px; height: auto; }
        .total { font-weight: bold; font-size: 1.2em; margin-top: 20px; }
    </style>
</head>
<body>

    <h1>Product: {{ $product->name }}</h1>
    <p><strong>Description:</strong> {{ $product->description ?? 'N/A' }}</p>

    <h2>Brands Details</h2>
    <table>
        <thead>
            <tr>
                <th>Brand Name</th>
                <th>Detail</th>
                <th>Image</th>
                <th>Price (₹)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($product->brands as $brand)
            <tr>
                <td>{{ $brand->brand_name }}</td>
                <td>{{ $brand->detail ?? 'N/A' }}</td>
                <td>
                    @if($brand->image)
                        <img src="{{ storage_path('app/public/' . $brand->image) }}" class="brand-image" alt="{{ $brand->brand_name }}">
                    @else
                        No Image
                    @endif
                </td>
                <td>₹ {{ number_format($brand->price, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        Total Price: ₹ {{ number_format($totalPrice, 2) }}
    </div>

</body>
</html>

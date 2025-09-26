<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product->name }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@1.5.10/css/pico.min.css">
    <style>
        body { max-width: 800px; margin: 2rem auto; }
        .muted { color: #6b7280; }
    </style>
</head>
<body>
<main>
    <a href="{{ route('products.index') }}">← Back to products</a>
    <h1>{{ $product->name }}</h1>
    <p><strong>${{ number_format($product->price, 2) }}</strong>
        @if ($product->special_price)
            <span class="muted" style="text-decoration:line-through;">${{ number_format($product->special_price, 2) }}</span>
        @endif
    </p>
    <p class="muted">Status: {{ $product->status ? 'Active' : 'Inactive' }}</p>
    <p>{{ $product->description }}</p>
    <p class="muted">Seller #{{ $product->seller_id }}</p>
</main>
</body>
</html>



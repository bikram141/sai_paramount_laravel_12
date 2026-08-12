<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Product Created</title>
</head>
<body>
    <h1>New Product Created</h1>
    <p>A new product has been added to the catalog.</p>
    <ul>
        <li><strong>ID:</strong> {{ $product->id }}</li>
        <li><strong>Name:</strong> {{ $product->name }}</li>
        <li><strong>Price:</strong> {{ $product->price }}</li>
        <li><strong>Status:</strong> {{ $product->status ? 'Active' : 'Inactive' }}</li>
    </ul>
</body>
</html>

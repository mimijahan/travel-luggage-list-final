<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Luggage Item</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <a href="{{ route('luggage.index') }}" class="btn btn-secondary mb-3">← Back to List</a>
        <h1 class="mb-4">Edit Luggage Item</h1>
        <form action="{{ route('luggage.update', $luggage->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="bag_type" class="form-label">Bag Type</label>
                <input type="text" class="form-control" id="bag_type" name="bag_type" value="{{ $luggage->bag_type }}" required>
            </div>
            <div class="mb-3">
                <label for="size" class="form-label">Size</label>
                <input type="text" class="form-control" id="size" name="size" value="{{ $luggage->size }}" required>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Price</label>
                <input type="number" step="0.01" class="form-control" id="price" name="price" value="{{ $luggage->price }}" required>
            </div>
            <div class="mb-3">
                <label for="color" class="form-label">Color</label>
                <input type="text" class="form-control" id="color" name="color" value="{{ $luggage->color }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</body>
</html>
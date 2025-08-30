<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Luggage List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        .luggage-card {
            box-shadow: 0 4px 8px rgba(0,0,0,.05);
            transition: transform 0.2s;
        }
        .luggage-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Travel Luggage for Sales</h1>
            <a href="{{ route('luggage.create') }}" class="btn btn-primary">Add New Luggage</a>
        </div>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach ($luggage as $item)
                <div class="col">
                    <div class="card h-100 luggage-card">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-primary">{{ $item->bag_type }}</h5>
                            <p class="card-text mb-1"><strong>Size:</strong> {{ $item->size }}</p>
                            <p class="card-text mb-1"><strong>Color:</strong> {{ $item->color }}</p>
                            <h4 class="mt-auto text-success fw-bold">${{ number_format($item->price, 2) }}</h4>
                            <div class="mt-2 d-flex">
                                <a href="{{ route('luggage.show', $item->id) }}" class="btn btn-info btn-sm me-2">View</a>
                                <a href="{{ route('luggage.edit', $item->id) }}" class="btn btn-warning btn-sm me-2">Edit</a>
                                <form action="{{ route('luggage.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this item?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
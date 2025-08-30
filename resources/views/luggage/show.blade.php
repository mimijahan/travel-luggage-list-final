<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $luggage->bag_type }} Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <a href="{{ route('luggage.index') }}" class="btn btn-secondary mb-3">← Back to List</a>
        <div class="card shadow-lg p-3 mb-5 bg-white rounded">
            <div class="card-body">
                <h1 class="card-title text-primary">{{ $luggage->bag_type }}</h1>
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <p class="lead mb-1"><strong>Size:</strong> {{ $luggage->size }}</p>
                        <p class="lead mb-1"><strong>Color:</strong> {{ $luggage->color }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="display-5 text-success fw-bold text-end">${{ number_format($luggage->price, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
{{-- resources/views/admin/edit.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - {{ $product->code }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f4f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .form-container { background: #fff; padding: 40px; border-radius: 12px; box-shadow: 0px 4px 15px rgba(0,0,0,0.15); width: 100%; max-width: 420px; box-sizing: border-box; }
        h2 { text-align: center; color: #333; margin-bottom: 25px; }
        .form-group { margin-bottom: 15px; }
        label { font-weight: 600; color: #555; display: block; margin-bottom: 5px; }
        input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; transition: 0.3s; box-sizing: border-box; }
        input:focus { border-color: #4A90E2; outline: none; box-shadow: 0 0 5px rgba(74, 144, 226, 0.5); }
        input[readonly] { background-color: #e9ecef; cursor: not-allowed; }
        button { width: 100%; padding: 12px; background: #6D0101; color: white; border: none; border-radius: 6px; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        button:hover { background: #8c0000; }
        .alert-danger { color: #721c24; background-color: #f8d7da; border-color: #f5c6cb; padding: 15px; margin-bottom: 20px; border-radius: 6px; }
        .alert-danger ul { margin: 0; padding-left: 20px; }
        .back-link { display: block; text-align: center; margin-top: 20px; color: #555; text-decoration: none; font-size: 14px; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Edit Product</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.products.update', $product->id) }}" method="post">
            @csrf
            @method('PUT') {{-- This tells Laravel to treat this as an UPDATE request --}}

            <div class="form-group">
                <label for="code">Code (Cannot be changed)</label>
                <input type="text" id="code" name="code" value="{{ $product->code }}" readonly>
            </div>
            <div class="form-group">
                <label for="designer_brand">Designer Brand</label>
                <input type="text" id="designer_brand" name="designer_brand" value="{{ old('designer_brand', $product->designer_brand) }}" required>
            </div>
            <div class="form-group">
                <label for="model_number">Model Number</label>
                <input type="text" id="model_number" name="model_number" value="{{ old('model_number', $product->model_number) }}" required>
            </div>
            <div class="form-group">
                <label for="country_of_origin">Country of Origin</label>
                <input type="text" id="country_of_origin" name="country_of_origin" value="{{ old('country_of_origin', $product->country_of_origin) }}" required>
            </div>
            <div class="form-group">
                <label for="manufactured_in">Manufactured In</label>
                <input type="text" id="manufactured_in" name="manufactured_in" value="{{ old('manufactured_in', $product->manufactured_in) }}" required>
            </div>
            <button type="submit">Update Product</button>
        </form>

        <a href="{{ route('admin.view') }}" class="back-link">&larr; Back to All Products</a>
    </div>
</body>
</html>
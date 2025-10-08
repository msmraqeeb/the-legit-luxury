{{-- resources/views/admin/add.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="icon" type="image/x-icon" href="{{ asset('images/logo.png') }}">
    <title>Add Data</title>
    <style>
        :root { --bg: #000; --fg: #fff; --hover-bg: #fff; --hover-fg: #000; --border: #000; }
        /* Combined body styles for centering and background */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            flex-direction: column; /* Allows nav and form to stack */
            padding-top: 80px; /* Space for the fixed nav */
        }
        .form-container {
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 380px;
            box-sizing: border-box;
        }
        h2 { text-align: center; color: #333; font-size: 22px; margin-bottom: 25px; }
        .form-group { margin-bottom: 15px; }
        label { font-weight: 600; color: #555; display: block; margin-bottom: 5px; }
        input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; transition: 0.3s; box-sizing: border-box; }
        input:focus { border-color: #4A90E2; outline: none; box-shadow: 0 0 5px rgba(74, 144, 226, 0.5); }
        button { width: 100%; padding: 12px; background: #6D0101; color: white; border: none; border-radius: 6px; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        button:hover { background: #8c0000; }
        
        /* Navigation styles */
        nav.menu {
            padding: 16px 12px;
            position: absolute; /* Position nav at the top */
            top: 10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 500px;
        }
        .menu ul { list-style: none; display: flex; justify-content: center; gap: 10px; margin: 0; padding: 0; }
        .menu a { display: inline-block; padding: 10px 16px; color: var(--fg); background: var(--bg); text-decoration: none; border: 1px solid transparent; border-radius: 999px; transition: all 0.15s ease; font-size: 14px; }
        .menu a:hover, .menu a:focus-visible { background: var(--hover-bg); color: var(--hover-fg); border-color: var(--border); outline: none; }

        /* Styles for success and error messages */
        .alert { padding: 15px; margin-bottom: 20px; border: 1px solid transparent; border-radius: 6px; }
        .alert-danger { color: #721c24; background-color: #f8d7da; border-color: #f5c6cb; }
        .alert-danger ul { margin: 0; padding-left: 20px; }
    </style>
</head>
<body>
    <nav class="menu" aria-label="Main">
        <ul>
          <li><a href="{{ route('home') }}">Home</a></li>
          <li><a href="{{ route('admin.add') }}">Add</a></li>
          <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
          <li><a href="{{ route('admin.view') }}">View</a></li>
        </ul>
    </nav>

    <div class="form-container">
        <h2>Add New Product</h2>

        {{-- Display Validation Errors from the Controller --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.add.store') }}" method="post">
            @csrf {{-- CSRF Protection Token --}}
            <div class="form-group"><label for="code">Code</label><input type="text" id="code" name="code" value="{{ old('code') }}" required></div>
            <div class="form-group"><label for="designer_brand">Designer Brand</label><input type="text" id="designer_brand" name="designer_brand" value="{{ old('designer_brand') }}" required></div>
            <div class="form-group"><label for="model_number">Model Number</label><input type="text" id="model_number" name="model_number" value="{{ old('model_number') }}" required></div>
            <div class="form-group"><label for="country_of_origin">Country of Origin</label><input type="text" id="country_of_origin" name="country_of_origin" value="{{ old('country_of_origin') }}" required></div>
            <div class="form-group"><label for="manufactured_in">Manufactured Year</label><input type="text" id="manufactured_in" name="manufactured_in" value="{{ old('manufactured_in') }}" required></div>
            <button type="submit">Add Product</button>
        </form>
    </div>
</body>
</html>
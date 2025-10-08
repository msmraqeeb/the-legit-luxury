{{-- resources/views/layouts/admin.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ece9e6, #ffffff);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .admin-container {
            text-align: center;
            background: #fff;
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0px 5px 20px rgba(0,0,0,0.1);
            max-width: 350px;
            width: 100%;
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
            font-size: 1.6rem;
        }
        .admin-btn {
            display: block;
            margin: 12px 0;
            padding: 12px 18px;
            font-size: 1rem;
            font-weight: bold;
            color: #fff;
            background: linear-gradient(45deg, #4CAF50, #45a049);
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
            position: relative;
        }
        .admin-btn i {
            margin-right: 8px;
        }
        .admin-btn:hover {
            background: linear-gradient(45deg, #45a049, #4CAF50);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        /* Different colors for variety */
        .btn-add { background: linear-gradient(45deg, #ff9800, #ff5722); }
        .btn-induct { background: linear-gradient(45deg, #2196f3, #1976d2); }
        .btn-login { background: linear-gradient(45deg, #9c27b0, #673ab7); }
        .btn-view { background: linear-gradient(45deg, #8bc34a, #4caf50); }
        .btn-add:hover { background: linear-gradient(45deg, #ff5722, #ff9800); }
        .btn-induct:hover { background: linear-gradient(45deg, #1976d2, #2196f3); }
        .btn-login:hover { background: linear-gradient(45deg, #673ab7, #9c27b0); }
        .btn-view:hover { background: linear-gradient(45deg, #4caf50, #8bc34a); }
        /* Responsive */
        @media (max-width: 400px) {
            .admin-container {
                padding: 25px 20px;
            }
            h2 {
                font-size: 1.4rem;
            }
        }
    </style>
</head>
<body>

    @yield('content')

</body>
</html>
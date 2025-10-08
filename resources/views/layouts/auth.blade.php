{{-- resources/views/layouts/auth.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - {{ config('app.name', 'Laravel') }}</title>

    {{-- This is a placeholder that our views will fill with their specific stylesheet --}}
    @yield('styles')
</head>
<body>
    
    @yield('content')

</body>
</html>
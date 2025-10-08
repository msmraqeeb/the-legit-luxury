{{-- resources/views/admin/view.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View & Search Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --bg: #000; --fg: #fff; --hover-bg: #fff; --hover-fg: #000; --border: #000; }
        body { padding: 20px; background-color: #f8f9fa; font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; }
        .container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1); }
        table { margin-top: 20px; }
        .action-buttons {
    display: flex;      /* Aligns items in a row */
    gap: 5px;           /* Adds a small space between the buttons */
    white-space: nowrap; /* Prevents wrapping if the cell is too narrow */
}
        nav.menu { padding: 16px 12px; }
        .menu ul { list-style: none; display: flex; justify-content: center; gap: 10px; margin: 0; padding: 0; }
        .menu a { display: inline-block; padding: 10px 16px; color: var(--fg); background: var(--bg); text-decoration: none; border: 1px solid transparent; border-radius: 999px; transition: all 0.15s ease; }
        .menu a:hover, .menu a:focus-visible { background: var(--hover-bg); color: var(--hover-fg); border-color: var(--border); outline: none; }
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

<div class="container">
    @if (session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif
    <h2 class="text-center mb-4">All Data</h2>
    <input type="text" id="search" class="form-control" placeholder="Search by Model Number, Brand or Code...">

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Code</th>
                    <th>Designer Brand</th>
                    <th>Model Number</th>
                    <th>Country of Origin</th>
                    <th>Manufactured In</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="table-data">
                {{-- Data will be loaded here via AJAX --}}
            </tbody>
        </table>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    
    // Function to load data via AJAX
    function loadData(query = '') {
        $.ajax({
            url: "{{ route('admin.fetch') }}", // Use Laravel's named route
            method: "POST",
            data: { 
                query: query,
                _token: '{{ csrf_token() }}' // Add CSRF token for security
            },
            success: function(data) {
                $("#table-data").html(data);
            }
        });
    }

    // Load all data initially when the page loads
    loadData();

    // Trigger search on keyup
    $("#search").keyup(function(){
        var searchQuery = $(this).val();
        loadData(searchQuery);
    });
});
</script>

</body>
</html>
{{-- resources/views/admin/partials/_product_rows.blade.php --}}
@forelse ($products as $product)
    <tr>
        <td>{{ $product->id }}</td>
        <td>{{ $product->code }}</td>
        <td>{{ $product->designer_brand }}</td>
        <td>{{ $product->model_number }}</td>
        <td>{{ $product->country_of_origin }}</td>
        <td>{{ $product->manufactured_in }}</td>
        <td>
    <div class="action-buttons">
        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-primary">Edit</a>
        {{-- This form submits a DELETE request to our destroy route --}}
<form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display: inline;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this product? This action cannot be undone.');">
        Delete
    </button>
</form>
    </div>
</td>
    </tr>
@empty
    <tr>
        <td colspan="7" class="text-center">No products found.</td>
    </tr>
@endforelse
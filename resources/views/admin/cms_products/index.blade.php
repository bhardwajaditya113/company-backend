@extends('admin.master')

@section('admin')

<div class="page-content">
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">CMS Products</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="card-title">CMS Products (9 Product Ventures)</h6>
                        <a href="{{ route('cms.products.create') }}" class="btn btn-primary">
                            <i data-feather="plus"></i> Add New Product
                        </a>
                    </div>
                    
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Slug</th>
                                    <th>Category</th>
                                    <th>Order</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $key => $product)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td><strong>{{ $product->name }}</strong></td>
                                    <td><code>{{ $product->slug }}</code></td>
                                    <td><span class="badge bg-info">{{ $product->category }}</span></td>
                                    <td>{{ $product->order }}</td>
                                    <td>
                                        <button class="toggle-status btn btn-sm {{ $product->is_active ? 'btn-success' : 'btn-secondary' }}" 
                                                data-id="{{ $product->id }}">
                                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                                        </button>
                                    </td>
                                    <td>
                                        <a href="{{ route('cms.products.edit', $product->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                            <i data-feather="edit-2"></i>
                                        </a>
                                        <form action="{{ route('cms.products.destroy', $product->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?')" title="Delete">
                                                <i data-feather="trash-2"></i>
                                            </button>
                                        </form>
                                        <a href="http://localhost:3000/products/{{ $product->slug }}" target="_blank" class="btn btn-sm btn-info" title="Preview">
                                            <i data-feather="external-link"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">No products found. <a href="{{ route('cms.products.create') }}">Add one now</a></td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.toggle-status').forEach(button => {
    button.addEventListener('click', function() {
        const productId = this.dataset.id;
        fetch(`/cms/products/${productId}/toggle`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                location.reload();
            }
        });
    });
});
</script>

@endsection

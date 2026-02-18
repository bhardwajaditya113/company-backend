@extends('admin.master')
@section('admin')

<div class="content">

    <!-- Start Content-->
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <a href="{{ route('cms.industries.create') }}" class="btn btn-primary">
                            <i data-feather="plus-circle"></i> Add New Industry
                        </a>
                    </div>
                    <h4 class="page-title">Manage Industries</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-centered mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Slug</th>
                                        <th>Tagline</th>
                                        <th>Icon</th>
                                        <th>Order</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($industries as $industry)
                                    <tr>
                                        <td>
                                            <strong>{{ $industry->name }}</strong>
                                        </td>
                                        <td>
                                            <code>{{ $industry->slug }}</code>
                                        </td>
                                        <td>{{ Str::limit($industry->tagline, 50) }}</td>
                                        <td>
                                            @if($industry->icon)
                                                <i data-feather="{{ $industry->icon }}"></i>
                                            @else
                                                <span class="text-muted">No icon</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $industry->display_order ?? 0 }}</span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm toggle-active {{ $industry->is_active ? 'btn-success' : 'btn-secondary' }}" 
                                                    data-id="{{ $industry->id }}">
                                                {{ $industry->is_active ? 'Active' : 'Inactive' }}
                                            </button>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('cms.industries.edit', $industry->id) }}" 
                                                   class="btn btn-sm btn-primary" title="Edit">
                                                    <i data-feather="edit"></i>
                                                </a>
                                                <button class="btn btn-sm btn-danger delete-industry" 
                                                        data-id="{{ $industry->id }}" title="Delete">
                                                    <i data-feather="trash-2"></i>
                                                </button>
                                                <a href="http://localhost:3000/industries/{{ $industry->slug }}" 
                                                   class="btn btn-sm btn-info" target="_blank" title="Preview">
                                                    <i data-feather="external-link"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <p class="text-muted mb-0">No industries found. Add your first industry to get started!</p>
                                        </td>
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
    <!-- container -->

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle active status
    document.querySelectorAll('.toggle-active').forEach(button => {
        button.addEventListener('click', function() {
            const industryId = this.dataset.id;
            fetch(`/cms/industries/${industryId}/toggle`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    this.classList.toggle('btn-success');
                    this.classList.toggle('btn-secondary');
                    this.textContent = data.is_active ? 'Active' : 'Inactive';
                }
            });
        });
    });

    // Delete industry
    document.querySelectorAll('.delete-industry').forEach(button => {
        button.addEventListener('click', function() {
            if(!confirm('Are you sure you want to delete this industry?')) return;
            
            const industryId = this.dataset.id;
            fetch(`/cms/industries/${industryId}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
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
});
</script>

@endsection

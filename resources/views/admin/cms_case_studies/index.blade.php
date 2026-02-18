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
                        <a href="{{ route('cms.case-studies.create') }}" class="btn btn-primary">
                            <i data-feather="plus-circle"></i> Add New Case Study
                        </a>
                    </div>
                    <h4 class="page-title">Manage Case Studies</h4>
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
                                        <th>Title</th>
                                        <th>Client</th>
                                        <th>Industry</th>
                                        <th>Featured</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($caseStudies as $caseStudy)
                                    <tr>
                                        <td>
                                            <strong>{{ $caseStudy->title }}</strong><br>
                                            <code>{{ $caseStudy->slug }}</code>
                                        </td>
                                        <td>{{ $caseStudy->client_name ?? 'N/A' }}</td>
                                        <td>
                                            @if($caseStudy->industry)
                                                <span class="badge bg-primary">{{ $caseStudy->industry }}</span>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button class="btn btn-sm toggle-featured {{ $caseStudy->is_featured ? 'btn-warning' : 'btn-secondary' }}" 
                                                    data-id="{{ $caseStudy->id }}">
                                                {{ $caseStudy->is_featured ? 'Featured' : 'Not Featured' }}
                                            </button>
                                        </td>
                                        <td>{{ $caseStudy->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('cms.case-studies.edit', $caseStudy->id) }}" 
                                                   class="btn btn-sm btn-primary" title="Edit">
                                                    <i data-feather="edit"></i>
                                                </a>
                                                <button class="btn btn-sm btn-danger delete-case-study" 
                                                        data-id="{{ $caseStudy->id }}" title="Delete">
                                                    <i data-feather="trash-2"></i>
                                                </button>
                                                <a href="http://localhost:3000/case-studies/{{ $caseStudy->slug }}" 
                                                   class="btn btn-sm btn-info" target="_blank" title="Preview">
                                                    <i data-feather="external-link"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <p class="text-muted mb-0">No case studies found. Add your first case study to showcase your work!</p>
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
    // Toggle featured status
    document.querySelectorAll('.toggle-featured').forEach(button => {
        button.addEventListener('click', function() {
            const caseStudyId = this.dataset.id;
            fetch(`/cms/case-studies/${caseStudyId}/toggle`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    this.classList.toggle('btn-warning');
                    this.classList.toggle('btn-secondary');
                    this.textContent = data.is_featured ? 'Featured' : 'Not Featured';
                }
            });
        });
    });

    // Delete case study
    document.querySelectorAll('.delete-case-study').forEach(button => {
        button.addEventListener('click', function() {
            if(!confirm('Are you sure you want to delete this case study?')) return;
            
            const caseStudyId = this.dataset.id;
            fetch(`/cms/case-studies/${caseStudyId}`, {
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

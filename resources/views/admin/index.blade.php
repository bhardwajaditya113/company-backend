@extends('admin.master')
@section('admin')

<div class="content">
    <div class="container-fluid">
        
        <!-- Page Title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="page-title">Website Analytics Dashboard</h4>
                    <p class="text-muted">Real-time overview of your website content and performance</p>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row">
            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mt-0 font-20">{{ $stats['services'] ?? 0 }}</h4>
                                <p class="text-muted mb-0">Total Services</p>
                            </div>
                            <div class="avatar-sm">
                                <span class="avatar-title bg-soft-primary text-primary rounded">
                                    <i data-feather="briefcase" class="icon-dual-primary"></i>
                                </span>
                            </div>
                        </div>
                        <div class="mt-3">
                            <span class="badge bg-success me-1">{{ $stats['active_services'] ?? 0 }} Active</span>
                            <a href="{{ route('cms.services.index') }}" class="text-muted">View all →</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mt-0 font-20">{{ $stats['products'] ?? 0 }}</h4>
                                <p class="text-muted mb-0">Product Ventures</p>
                            </div>
                            <div class="avatar-sm">
                                <span class="avatar-title bg-soft-success text-success rounded">
                                    <i data-feather="package" class="icon-dual-success"></i>
                                </span>
                            </div>
                        </div>
                        <div class="mt-3">
                            <span class="badge bg-success me-1">{{ $stats['active_products'] ?? 0 }} Active</span>
                            <a href="{{ route('cms.products.index') }}" class="text-muted">View all →</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mt-0 font-20">{{ $stats['industries'] ?? 0 }}</h4>
                                <p class="text-muted mb-0">Industries Served</p>
                            </div>
                            <div class="avatar-sm">
                                <span class="avatar-title bg-soft-warning text-warning rounded">
                                    <i data-feather="layers" class="icon-dual-warning"></i>
                                </span>
                            </div>
                        </div>
                        <div class="mt-3">
                            <span class="badge bg-success me-1">{{ $stats['active_industries'] ?? 0 }} Active</span>
                            <a href="{{ route('cms.industries.index') }}" class="text-muted">View all →</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mt-0 font-20">{{ $stats['case_studies'] ?? 0 }}</h4>
                                <p class="text-muted mb-0">Case Studies</p>
                            </div>
                            <div class="avatar-sm">
                                <span class="avatar-title bg-soft-info text-info rounded">
                                    <i data-feather="book-open" class="icon-dual-info"></i>
                                </span>
                            </div>
                        </div>
                        <div class="mt-3">
                            <span class="badge bg-warning me-1">{{ $stats['featured_case_studies'] ?? 0 }} Featured</span>
                            <a href="{{ route('cms.case-studies.index') }}" class="text-muted">View all →</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity & Quick Actions -->
        <div class="row">
            <div class="col-xl-8">
                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title mb-3">Recent Services</h4>
                        <div class="table-responsive">
                            <table class="table table-hover table-centered mb-0">
                                <thead>
                                    <tr>
                                        <th>Service Name</th>
                                        <th>Icon</th>
                                        <th>Status</th>
                                        <th>Order</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recent_services ?? [] as $service)
                                    <tr>
                                        <td>
                                            <strong>{{ $service->name }}</strong><br>
                                            <small class="text-muted">{{ Str::limit($service->tagline, 50) }}</small>
                                        </td>
                                        <td>
                                            @if($service->icon)
                                                <i data-feather="{{ $service->icon }}"></i>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge {{ $service->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $service->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>{{ $service->display_order ?? 0 }}</td>
                                        <td>
                                            <a href="{{ route('cms.services.edit', $service->id) }}" class="btn btn-xs btn-primary">Edit</a>
                                            <a href="http://localhost:3000/services/{{ $service->slug }}" target="_blank" class="btn btn-xs btn-info">View</a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-3">
                                            <p class="text-muted mb-0">No services found. <a href="{{ route('cms.services.create') }}">Add your first service</a></p>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title mb-3">Quick Actions</h4>
                        <div class="d-grid gap-2">
                            <a href="{{ route('cms.services.create') }}" class="btn btn-primary">
                                <i data-feather="plus-circle" class="icon-xs me-1"></i> Add New Service
                            </a>
                            <a href="{{ route('cms.products.create') }}" class="btn btn-success">
                                <i data-feather="plus-circle" class="icon-xs me-1"></i> Add New Product
                            </a>
                            <a href="{{ route('cms.industries.create') }}" class="btn btn-warning">
                                <i data-feather="plus-circle" class="icon-xs me-1"></i> Add New Industry
                            </a>
                            <a href="{{ route('cms.case-studies.create') }}" class="btn btn-info">
                                <i data-feather="plus-circle" class="icon-xs me-1"></i> Add New Case Study
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title mb-3">Recent Products</h4>
                        <div class="list-group list-group-flush">
                            @forelse($recent_products ?? [] as $product)
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0">{{ $product->name }}</h6>
                                        <small class="text-muted">{{ $product->category }}</small>
                                    </div>
                                    <span class="badge {{ $product->is_active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $product->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                            </div>
                            @empty
                            <p class="text-muted text-center py-3">No products yet</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Distribution -->
        <div class="row">
            <div class="col-xl-6">
                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title mb-3">Industries Overview</h4>
                        <div class="table-responsive">
                            <table class="table table-sm table-centered mb-0">
                                <thead>
                                    <tr>
                                        <th>Industry</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recent_industries ?? [] as $industry)
                                    <tr>
                                        <td>
                                            <i data-feather="{{ $industry->icon ?? 'building' }}" class="icon-xs me-1"></i>
                                            {{ $industry->name }}
                                        </td>
                                        <td>
                                            <span class="badge {{ $industry->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $industry->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('cms.industries.edit', $industry->id) }}" class="btn btn-xs btn-primary">Edit</a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-3">No industries found</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title mb-3">Featured Case Studies</h4>
                        <div class="table-responsive">
                            <table class="table table-sm table-centered mb-0">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Client</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($featured_case_studies ?? [] as $caseStudy)
                                    <tr>
                                        <td>
                                            <strong>{{ Str::limit($caseStudy->title, 40) }}</strong>
                                        </td>
                                        <td>{{ $caseStudy->client_name ?? 'N/A' }}</td>
                                        <td>
                                            <a href="{{ route('cms.case-studies.edit', $caseStudy->id) }}" class="btn btn-xs btn-primary">Edit</a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-3">No featured case studies</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Status -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title mb-3">System Status</h4>
                        <div class="row text-center">
                            <div class="col-md-3">
                                <div class="p-3">
                                    <i data-feather="check-circle" class="text-success icon-lg"></i>
                                    <h5 class="mt-2">Backend API</h5>
                                    <p class="text-muted mb-0">Running</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3">
                                    <i data-feather="check-circle" class="text-success icon-lg"></i>
                                    <h5 class="mt-2">Frontend</h5>
                                    <p class="text-muted mb-0"><a href="http://localhost:3000" target="_blank">localhost:3000</a></p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3">
                                    <i data-feather="database" class="text-info icon-lg"></i>
                                    <h5 class="mt-2">Database</h5>
                                    <p class="text-muted mb-0">SQLite</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3">
                                    <i data-feather="zap" class="text-warning icon-lg"></i>
                                    <h5 class="mt-2">Cache</h5>
                                    <p class="text-muted mb-0">1 Hour</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection 

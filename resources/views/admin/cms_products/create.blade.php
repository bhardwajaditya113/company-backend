@extends('admin.master')
@section('admin')

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <a href="{{ route('cms.products.index') }}" class="btn btn-secondary">
                            <i data-feather="arrow-left"></i> Back to Products
                        </a>
                    </div>
                    <h4 class="page-title">Add New Product</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('cms.products.store') }}" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label class="form-label">Product Name *</label>
                                        <input type="text" class="form-control" name="name" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Slug</label>
                                        <input type="text" class="form-control" name="slug">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Tagline</label>
                                        <input type="text" class="form-control" name="tagline">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Description *</label>
                                        <textarea class="form-control" name="description" rows="4" required></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Features (JSON Array)</label>
                                        <textarea class="form-control" name="features" rows="6" placeholder='["Feature 1", "Feature 2"]'></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Attached Services (JSON Array)</label>
                                        <textarea class="form-control" name="attached_services" rows="4" placeholder='["service-slug-1", "service-slug-2"]'></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Pricing Tiers (JSON Object)</label>
                                        <textarea class="form-control" name="pricing_tiers" rows="8" placeholder='{"basic": {"name": "Basic", "price": 99}, "pro": {"name": "Pro", "price": 299}}'></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Target Segments (JSON Array)</label>
                                        <textarea class="form-control" name="target_segments" rows="4" placeholder='["SMBs", "Enterprises"]'></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Competitors (JSON Array)</label>
                                        <textarea class="form-control" name="competitors" rows="4" placeholder='["Competitor 1", "Competitor 2"]'></textarea>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Category *</label>
                                        <select class="form-control" name="category" required>
                                            <option value="">Select Category</option>
                                            <option value="marketplace">Marketplace</option>
                                            <option value="management">Management System</option>
                                            <option value="portal">Portal</option>
                                            <option value="booking">Booking System</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Icon</label>
                                        <input type="text" class="form-control" name="icon" placeholder="shopping-cart, briefcase">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Display Order</label>
                                        <input type="number" class="form-control" name="display_order" value="0">
                                    </div>

                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                                            <label class="form-check-label">Active</label>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Meta Data (JSON Object)</label>
                                        <textarea class="form-control" name="meta_data" rows="6" placeholder='{"keywords": "keyword1, keyword2"}'></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i data-feather="save"></i> Create Product
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

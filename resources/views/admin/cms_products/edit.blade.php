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
                    <h4 class="page-title">Edit Product</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('cms.products.update', $product->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label class="form-label">Product Name *</label>
                                        <input type="text" class="form-control" name="name" value="{{ $product->name }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Slug</label>
                                        <input type="text" class="form-control" name="slug" value="{{ $product->slug }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Tagline</label>
                                        <input type="text" class="form-control" name="tagline" value="{{ $product->tagline }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Description *</label>
                                        <textarea class="form-control" name="description" rows="4" required>{{ $product->description }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Features (JSON Array)</label>
                                        <textarea class="form-control" name="features" rows="6">{{ is_array($product->features) ? json_encode($product->features, JSON_PRETTY_PRINT) : $product->features }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Attached Services (JSON Array)</label>
                                        <textarea class="form-control" name="attached_services" rows="4">{{ is_array($product->attached_services) ? json_encode($product->attached_services, JSON_PRETTY_PRINT) : $product->attached_services }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Pricing Tiers (JSON Object)</label>
                                        <textarea class="form-control" name="pricing_tiers" rows="8">{{ is_array($product->pricing_tiers) ? json_encode($product->pricing_tiers, JSON_PRETTY_PRINT) : $product->pricing_tiers }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Target Segments (JSON Array)</label>
                                        <textarea class="form-control" name="target_segments" rows="4">{{ is_array($product->target_segments) ? json_encode($product->target_segments, JSON_PRETTY_PRINT) : $product->target_segments }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Competitors (JSON Array)</label>
                                        <textarea class="form-control" name="competitors" rows="4">{{ is_array($product->competitors) ? json_encode($product->competitors, JSON_PRETTY_PRINT) : $product->competitors }}</textarea>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Category *</label>
                                        <select class="form-control" name="category" required>
                                            <option value="">Select Category</option>
                                            <option value="marketplace" {{ $product->category == 'marketplace' ? 'selected' : '' }}>Marketplace</option>
                                            <option value="management" {{ $product->category == 'management' ? 'selected' : '' }}>Management System</option>
                                            <option value="portal" {{ $product->category == 'portal' ? 'selected' : '' }}>Portal</option>
                                            <option value="booking" {{ $product->category == 'booking' ? 'selected' : '' }}>Booking System</option>
                                            <option value="other" {{ $product->category == 'other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Icon</label>
                                        <input type="text" class="form-control" name="icon" value="{{ $product->icon }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Display Order</label>
                                        <input type="number" class="form-control" name="display_order" value="{{ $product->display_order }}">
                                    </div>

                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }}>
                                            <label class="form-check-label">Active</label>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Meta Data (JSON Object)</label>
                                        <textarea class="form-control" name="meta_data" rows="6">{{ is_array($product->meta_data) ? json_encode($product->meta_data, JSON_PRETTY_PRINT) : $product->meta_data }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i data-feather="save"></i> Update Product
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

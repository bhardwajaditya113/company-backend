@extends('admin.master')
@section('admin')

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <a href="{{ route('cms.industries.index') }}" class="btn btn-secondary">
                            <i data-feather="arrow-left"></i> Back to Industries
                        </a>
                    </div>
                    <h4 class="page-title">Add New Industry</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('cms.industries.store') }}" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label class="form-label">Industry Name *</label>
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
                                        <label class="form-label">Challenges (JSON Array)</label>
                                        <textarea class="form-control" name="challenges" rows="6" placeholder='["Challenge 1", "Challenge 2"]'></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Solutions (JSON Array)</label>
                                        <textarea class="form-control" name="solutions" rows="6" placeholder='["Solution 1", "Solution 2"]'></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Related Services (JSON Array)</label>
                                        <textarea class="form-control" name="related_services" rows="4" placeholder='["service-slug-1", "service-slug-2"]'></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Related Products (JSON Array)</label>
                                        <textarea class="form-control" name="related_products" rows="4" placeholder='["product-slug-1", "product-slug-2"]'></textarea>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Icon</label>
                                        <input type="text" class="form-control" name="icon" placeholder="building, heart, shopping-bag">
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
                                    <i data-feather="save"></i> Create Industry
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

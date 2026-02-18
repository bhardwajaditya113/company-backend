@extends('admin.master')
@section('admin')

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <a href="{{ route('cms.case-studies.index') }}" class="btn btn-secondary">
                            <i data-feather="arrow-left"></i> Back to Case Studies
                        </a>
                    </div>
                    <h4 class="page-title">Add New Case Study</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('cms.case-studies.store') }}" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label class="form-label">Title *</label>
                                        <input type="text" class="form-control" name="title" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Slug</label>
                                        <input type="text" class="form-control" name="slug">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Client Name</label>
                                        <input type="text" class="form-control" name="client_name">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Challenge *</label>
                                        <textarea class="form-control" name="challenge" rows="4" required></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Solution *</label>
                                        <textarea class="form-control" name="solution" rows="4" required></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Results</label>
                                        <textarea class="form-control" name="results" rows="4"></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Testimonial</label>
                                        <textarea class="form-control" name="testimonial" rows="3"></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Metrics (JSON Object)</label>
                                        <textarea class="form-control" name="metrics" rows="6" placeholder='{"roi": "300%", "time_saved": "50%", "efficiency": "80%"}'></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Services Used (JSON Array)</label>
                                        <textarea class="form-control" name="services_used" rows="4" placeholder='["service-slug-1", "service-slug-2"]'></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Products Used (JSON Array)</label>
                                        <textarea class="form-control" name="products_used" rows="4" placeholder='["product-slug-1", "product-slug-2"]'></textarea>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Industry</label>
                                        <input type="text" class="form-control" name="industry" placeholder="Healthcare, Retail, BFSI">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Featured Image URL</label>
                                        <input type="text" class="form-control" name="featured_image" placeholder="https://example.com/image.jpg">
                                    </div>

                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="is_featured" value="1">
                                            <label class="form-check-label">Featured</label>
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
                                    <i data-feather="save"></i> Create Case Study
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

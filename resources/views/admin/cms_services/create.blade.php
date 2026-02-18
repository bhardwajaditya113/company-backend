@extends('admin.master')
@section('admin')

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <a href="{{ route('cms.services.index') }}" class="btn btn-secondary">
                            <i data-feather="arrow-left"></i> Back to Services
                        </a>
                    </div>
                    <h4 class="page-title">Add New Service</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('cms.services.store') }}" method="POST" id="serviceForm">
                            @csrf

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label class="form-label">Service Name *</label>
                                        <input type="text" class="form-control" name="name" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Slug</label>
                                        <input type="text" class="form-control" name="slug" placeholder="Auto-generated if empty">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Tagline</label>
                                        <input type="text" class="form-control" name="tagline" placeholder="Brief one-liner">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Description *</label>
                                        <textarea class="form-control" name="description" rows="4" required></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Offerings (JSON Array)</label>
                                        <textarea class="form-control" name="offerings" rows="6" placeholder='["Offering 1", "Offering 2", "Offering 3"]'></textarea>
                                        <small class="text-muted">Enter as JSON array of strings</small>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Benefits (JSON Array)</label>
                                        <textarea class="form-control" name="benefits" rows="6" placeholder='["Benefit 1", "Benefit 2", "Benefit 3"]'></textarea>
                                        <small class="text-muted">Enter as JSON array of strings</small>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Case Studies (JSON Array)</label>
                                        <textarea class="form-control" name="case_studies" rows="4" placeholder='["case-study-slug-1", "case-study-slug-2"]'></textarea>
                                        <small class="text-muted">Enter as JSON array of case study slugs</small>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Icon</label>
                                        <input type="text" class="form-control" name="icon" placeholder="cloud, code, database">
                                        <small class="text-muted">Lucide icon name</small>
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
                                        <textarea class="form-control" name="meta_data" rows="6" placeholder='{"keywords": "keyword1, keyword2", "description": "SEO description"}'></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i data-feather="save"></i> Create Service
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

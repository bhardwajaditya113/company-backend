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
                    <h4 class="page-title">Edit Case Study</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('cms.case-studies.update', $caseStudy->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label class="form-label">Title *</label>
                                        <input type="text" class="form-control" name="title" value="{{ $caseStudy->title }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Slug</label>
                                        <input type="text" class="form-control" name="slug" value="{{ $caseStudy->slug }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Client Name</label>
                                        <input type="text" class="form-control" name="client_name" value="{{ $caseStudy->client_name }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Challenge *</label>
                                        <textarea class="form-control" name="challenge" rows="4" required>{{ $caseStudy->challenge }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Solution *</label>
                                        <textarea class="form-control" name="solution" rows="4" required>{{ $caseStudy->solution }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Results</label>
                                        <textarea class="form-control" name="results" rows="4">{{ $caseStudy->results }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Testimonial</label>
                                        <textarea class="form-control" name="testimonial" rows="3">{{ $caseStudy->testimonial }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Metrics (JSON Object)</label>
                                        <textarea class="form-control" name="metrics" rows="6">{{ is_array($caseStudy->metrics) ? json_encode($caseStudy->metrics, JSON_PRETTY_PRINT) : $caseStudy->metrics }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Services Used (JSON Array)</label>
                                        <textarea class="form-control" name="services_used" rows="4">{{ is_array($caseStudy->services_used) ? json_encode($caseStudy->services_used, JSON_PRETTY_PRINT) : $caseStudy->services_used }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Products Used (JSON Array)</label>
                                        <textarea class="form-control" name="products_used" rows="4">{{ is_array($caseStudy->products_used) ? json_encode($caseStudy->products_used, JSON_PRETTY_PRINT) : $caseStudy->products_used }}</textarea>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Industry</label>
                                        <input type="text" class="form-control" name="industry" value="{{ $caseStudy->industry }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Featured Image URL</label>
                                        <input type="text" class="form-control" name="featured_image" value="{{ $caseStudy->featured_image }}">
                                    </div>

                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" {{ $caseStudy->is_featured ? 'checked' : '' }}>
                                            <label class="form-check-label">Featured</label>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Meta Data (JSON Object)</label>
                                        <textarea class="form-control" name="meta_data" rows="6">{{ is_array($caseStudy->meta_data) ? json_encode($caseStudy->meta_data, JSON_PRETTY_PRINT) : $caseStudy->meta_data }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i data-feather="save"></i> Update Case Study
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

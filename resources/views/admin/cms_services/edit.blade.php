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
                    <h4 class="page-title">Edit Service</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('cms.services.update', $service->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label class="form-label">Service Name *</label>
                                        <input type="text" class="form-control" name="name" value="{{ $service->name }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Slug</label>
                                        <input type="text" class="form-control" name="slug" value="{{ $service->slug }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Tagline</label>
                                        <input type="text" class="form-control" name="tagline" value="{{ $service->tagline }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Description *</label>
                                        <textarea class="form-control" name="description" rows="4" required>{{ $service->description }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Offerings (JSON Array)</label>
                                        <textarea class="form-control" name="offerings" rows="6">{{ is_array($service->offerings) ? json_encode($service->offerings, JSON_PRETTY_PRINT) : $service->offerings }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Benefits (JSON Array)</label>
                                        <textarea class="form-control" name="benefits" rows="6">{{ is_array($service->benefits) ? json_encode($service->benefits, JSON_PRETTY_PRINT) : $service->benefits }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Case Studies (JSON Array)</label>
                                        <textarea class="form-control" name="case_studies" rows="4">{{ is_array($service->case_studies) ? json_encode($service->case_studies, JSON_PRETTY_PRINT) : $service->case_studies }}</textarea>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Icon</label>
                                        <input type="text" class="form-control" name="icon" value="{{ $service->icon }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Display Order</label>
                                        <input type="number" class="form-control" name="display_order" value="{{ $service->display_order }}">
                                    </div>

                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $service->is_active ? 'checked' : '' }}>
                                            <label class="form-check-label">Active</label>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Meta Data (JSON Object)</label>
                                        <textarea class="form-control" name="meta_data" rows="6">{{ is_array($service->meta_data) ? json_encode($service->meta_data, JSON_PRETTY_PRINT) : $service->meta_data }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i data-feather="save"></i> Update Service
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

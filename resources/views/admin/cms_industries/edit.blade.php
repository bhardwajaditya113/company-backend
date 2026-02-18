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
                    <h4 class="page-title">Edit Industry</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('cms.industries.update', $industry->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label class="form-label">Industry Name *</label>
                                        <input type="text" class="form-control" name="name" value="{{ $industry->name }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Slug</label>
                                        <input type="text" class="form-control" name="slug" value="{{ $industry->slug }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Tagline</label>
                                        <input type="text" class="form-control" name="tagline" value="{{ $industry->tagline }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Description *</label>
                                        <textarea class="form-control" name="description" rows="4" required>{{ $industry->description }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Challenges (JSON Array)</label>
                                        <textarea class="form-control" name="challenges" rows="6">{{ is_array($industry->challenges) ? json_encode($industry->challenges, JSON_PRETTY_PRINT) : $industry->challenges }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Solutions (JSON Array)</label>
                                        <textarea class="form-control" name="solutions" rows="6">{{ is_array($industry->solutions) ? json_encode($industry->solutions, JSON_PRETTY_PRINT) : $industry->solutions }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Related Services (JSON Array)</label>
                                        <textarea class="form-control" name="related_services" rows="4">{{ is_array($industry->related_services) ? json_encode($industry->related_services, JSON_PRETTY_PRINT) : $industry->related_services }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Related Products (JSON Array)</label>
                                        <textarea class="form-control" name="related_products" rows="4">{{ is_array($industry->related_products) ? json_encode($industry->related_products, JSON_PRETTY_PRINT) : $industry->related_products }}</textarea>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Icon</label>
                                        <input type="text" class="form-control" name="icon" value="{{ $industry->icon }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Display Order</label>
                                        <input type="number" class="form-control" name="display_order" value="{{ $industry->display_order }}">
                                    </div>

                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $industry->is_active ? 'checked' : '' }}>
                                            <label class="form-check-label">Active</label>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Meta Data (JSON Object)</label>
                                        <textarea class="form-control" name="meta_data" rows="6">{{ is_array($industry->meta_data) ? json_encode($industry->meta_data, JSON_PRETTY_PRINT) : $industry->meta_data }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i data-feather="save"></i> Update Industry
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

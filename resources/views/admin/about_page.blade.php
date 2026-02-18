@extends('admin.master')
@section('admin')

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="page-title">About Page Settings</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('update.aboutus') }}" method="POST">
                            @csrf
                            
                            <div class="mb-3">
                                <label class="form-label">About Section Title</label>
                                <input type="text" class="form-control" name="title" placeholder="About InfinityLoop">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">About Content</label>
                                <textarea class="form-control" name="content" rows="6" placeholder="Write about your company..."></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">Update About Page</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

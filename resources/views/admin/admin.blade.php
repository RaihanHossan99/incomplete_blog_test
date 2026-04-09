@extends('admin.index')

@section('title', 'Category Management')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Category Management</h2>
    <a href="{{ route('post.create') }}" class="btn btn-primary">
        + Add Category
    </a>
</div>
<!-- Category Table -->
<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped text-center mb-0">
            <thead class="table-light">
                <tr>
                    <th width="5%">#</th>
                    <th width="20%">Image</th>
                    <th width="25%">Category Name</th>
                    <th width="25%">Slug</th>
                    <th width="25%">Action</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

@endsection
@extends('admin.index')

@section('title', 'Post Create Page')

@section('middleContent')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <!-- Responsive Category Form -->
    <form class="container p-3 p-md-4 p-lg-5 shadow-sm bg-white rounded" enctype="multipart/form-data" method="POST"
        action="{{ route('post.create') }}">
        @csrf

        <!-- Category Image -->
        <div class="mb-3">
            <label for="image" class="form-label fw-semibold">Category Image</label>
            <input type="file" name="image" id="image" class="form-control" required>
            @error('image')
                <p class="text-danger small">{{ $message }}</p>
            @enderror
        </div>

        <!-- Category Name -->
        <div class="mb-3">
            <label for="categoryName" class="form-label fw-semibold">Category Name</label>
            <input type="text" name="name" id="categoryName" class="form-control" placeholder="Enter category name"
                required>
            @error('name')
                <p class="text-danger small">{{ $message }}</p>
            @enderror
        </div>

        <!-- Slug (Auto-generated) -->
        <div class="mb-3">
            <label for="categorySlug" class="form-label fw-semibold">Slug (Auto-generated)</label>
            <input type="text" name="slug" id="categorySlug" class="form-control" readonly>
            @error('slug')
                <p class="text-danger small">{{ $message }}</p>
            @enderror
        </div>

        <!-- Description -->
        <div class="mb-3">
            <label for="description" class="form-label fw-semibold">Description</label>
            <textarea name="description" id="description" class="form-control" rows="3" placeholder="Enter description"></textarea>
            @error('description')
                <p class="text-danger small">{{ $message }}</p>
            @enderror
        </div>

        <!-- Area -->
        <div class="mb-3">
            <label for="area" class="form-label fw-semibold">Area</label>
            <input type="text" name="area" id="area" class="form-control" placeholder="Enter area">
            @error('area')
                <p class="text-danger small">{{ $message }}</p>
            @enderror
        </div>

        <!-- Submit Button -->
        <div class="text-center">
            <input type="submit" value="Submit Now!" class="btn btn-primary">
        </div>
    </form>
@endsection

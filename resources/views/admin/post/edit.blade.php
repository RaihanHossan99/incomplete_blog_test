@extends('admin.index')
@section("title", "Post Edit & Update Page")
@section('content')
    <div class="container mt-4">
        <div class="card shadow-sm">
            <div class="card-header bg-warning">
                <h4 class="mb-0">Edit Post</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('post.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Image --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Current Image</label><br>
                        <img src="{{ asset('post/' . $data->image) }}" width="120" class="rounded border mb-2">

                        <label class="form-label fw-semibold mt-2">Change Image</label>
                        <input type="file" name="image" class="form-control">
                        @error('image')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Name --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category Name</label>
                        <input type="text" name="name" value="{{ $data->name }}" class="form-control" required>
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Slug --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Slug</label>
                        <input type="text" name="slug" value="{{ $data->slug }}" class="form-control" required>
                        @error('slug')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Description</label>
                        <textarea name="description" id="description" class="form-control" rows="3" placeholder="Enter description">{!! $data->description !!}</textarea>
                        @error('description')
                            <p class="text-danger small">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Area --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Area</label>
                        <input type="text" name="area" value="{{ $data->area }}" class="form-control">
                        @error('area')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-success">Update Now</button>
                        <a href="#" class="btn btn-secondary">Back</a>
                    </div>

                </form>

            </div>
        </div>
    </div>
@endsection

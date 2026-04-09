@extends('admin.index')
@section('title', "Post Management")
@section('buttonManage')
    <a href="{{ route('post.page') }}" class="btn btn-primary">
        + Add Category
    </a>
@endsection

@section('content')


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
                <tbody>
                    @if ($posts->count() > 0)
                        @foreach ($posts as $post)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <img src="{{ asset('post/' . $post->image) }}" width="60" class="rounded">
                                </td>

                                <td>{{ $post->name }}</td>

                                <td>{{ $post->slug }}</td>

                                <td>
                                    <div class="d-flex flex-wrap gap-2">

                                        <!-- Edit Button -->
                                        <a href="{{ route('post.edit.page', $post->id) }}"
                                            class="btn btn-warning btn-sm d-flex align-items-center">
                                            Edit
                                        </a>

                                        <!-- Delete Button -->
                                        <form action="{{ route('post.delete', $post->id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this post?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm d-flex align-items-center">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">
                                No posts found.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

@endsection

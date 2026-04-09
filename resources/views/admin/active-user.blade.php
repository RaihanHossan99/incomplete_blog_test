@extends('admin.index') <!-- or your master layout -->

@section('title', 'All Users')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">All Registered Users</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light text-center">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>User Type</th>
                    <th>Register IP</th>
                    <th>Register Location</th>
                    <th>Register ISP</th>
                    <th>Register Browser</th>
                    <th>Register Device</th>
                    <th>Current IP</th>
                    <th>Current Location</th>
                    <th>Current ISP</th>
                    <th>Current Browser</th>
                    <th>Current Device</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @php $count = 1; @endphp
                @foreach($users as $user)
                    <tr>
                        <td>{{ $count++ }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->userType }}</td>
                        <td>{{ $user->register_ip }}</td>
                        <td>{{ $user->register_city }}, {{ $user->register_country }}</td>
                        <td>{{ $user->register_isp }}</td>
                        <td>{{ $user->register_browser }}</td>
                        <td>{{ $user->register_device }}</td>
                        <td>{{ $user->current_ip }}</td>
                        <td>{{ $user->current_city }}, {{ $user->current_country }}</td>
                        <td>{{ $user->current_isp }}</td>
                        <td>{{ $user->current_browser }}</td>
                        <td>{{ $user->current_device }}</td>
                        <td>
                            {{-- <a href="{{ route('admin.edit', $user->id) }}" class="btn btn-warning btn-sm mb-1">Edit</a> --}}
                            {{-- <form action="{{ route('user.delete', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Delete</button>
                            </form> --}}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
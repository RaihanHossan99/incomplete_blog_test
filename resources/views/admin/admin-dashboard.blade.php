@extends('admin.index')

@section('title', 'Dashboard Analytics')

@section('content')
<div class="container-fluid">

    <!-- Row 1: Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm p-3">
                <h6>Total Users</h6>
                <h3 class="fw-bold">{{ $totalUsers ?? 0 }}</h3>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm p-3">
                <h6>Active Users</h6>
                <h3 class="fw-bold">{{ $activeUsers ?? 0 }}</h3>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm p-3">
                <h6>New Signups</h6>
                <h3 class="fw-bold">{{ $newUsers ?? 0 }}</h3>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm p-3">
                <h6>Devices</h6>
                <h3 class="fw-bold">{{ $deviceCount ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <!-- Row 2: Charts -->
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card shadow-sm p-3">
                <h5 class="mb-3">User Growth (Last 7 Days)</h5>
                <canvas id="userGrowthChart" height="200"></canvas>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow-sm p-3">
                <h5 class="mb-3">Device Types</h5>
                <canvas id="deviceChart" height="200"></canvas>
            </div>
        </div>
    </div>

    <!-- Row 3: Users Table -->
    <div class="row g-4">
        <div class="col-12">
            <div class="card shadow-sm p-3">
                <h5 class="mb-3">Recent Users</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>IP Address</th>
                                <th>Location</th>
                                <th>Device</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentUsers ?? [] as $key => $user)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->ip_address }}</td>
                                    <td>{{ $user->location }}</td>
                                    <td>{{ $user->device_type }}</td>
                                    <td>
                                        @if($user->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-3">No users found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@section('middleContent')
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // User Growth Line Chart
    const userGrowthCtx = document.getElementById('userGrowthChart').getContext('2d');
    const userGrowthChart = new Chart(userGrowthCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($userGrowthDates ?? []) !!}, // e.g., ['Mon','Tue','Wed']
            datasets: [{
                label: 'New Users',
                data: {!! json_encode($userGrowthCounts ?? []) !!}, // e.g., [12,15,8]
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 2,
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: true } },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // Device Type Pie Chart
    const deviceCtx = document.getElementById('deviceChart').getContext('2d');
    const deviceChart = new Chart(deviceCtx, {
        type: 'pie',
        data: {
            labels: {!! json_encode($deviceTypes ?? ['Desktop','Mobile','Tablet']) !!},
            datasets: [{
                label: 'Device Distribution',
                data: {!! json_encode($deviceCounts ?? [40,35,25]) !!},
                backgroundColor: [
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(75, 192, 192, 0.7)'
                ],
                borderColor: [
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>
@endsection
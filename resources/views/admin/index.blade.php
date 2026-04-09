<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('image/Logo.png') }}" type="image/x-icon">
    <title>@yield('title', "Admin Panel Dashboard")</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fa;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: #1e293b;
            height: 100vh;
            position: fixed;
            padding: 20px;
        }

        .sidebar h4 {
            color: #fff;
            font-size: 18px;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            padding: 10px 0;
            text-decoration: none;
            font-size: 15px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            color: #fff;
            font-weight: bold;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .content {
                margin-left: 0 !important;
            }
        }

        .content {
            margin-left: 270px;
            padding: 40px 20px;
        }
    </style>

</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar d-lg-block d-none">
        <h4>Admin Panel</h4>
        <a href="{{ route('admin.home.page') }}">Dashboard</a>
        <a href="{{ route('post.home.page') }}" class="active">Categories</a>
        <a href="{{ route('active.user') }}">Users</a>
        <a href="#">Settings</a>
    </div>

    <!-- Mobile Sidebar -->
    <div class="d-lg-none bg-dark text-white p-3">
        <button class="btn btn-light" data-bs-toggle="collapse" data-bs-target="#mobileMenu">☰ Menu</button>

        <div class="collapse mt-3" id="mobileMenu">
            <a href="{{ route('admin.home.page') }}" class="d-block text-white py-2">Dashboard</a>
            <a href="{{ route('post.page') }}" class="d-block text-white py-2">Categories</a>
            <a href="#" class="d-block text-white py-2">Posts</a>
            <a href="#" class="d-block text-white py-2">Users</a>
            <a href="#" class="d-block text-white py-2">Settings</a>
        </div>
    </div>


    <!-- Main Content -->
    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Category Management</h2>
            <a href="{{ url()->previous() }}" class="btn btn-primary">back</a>
            @yield('buttonManage')
        </div>
        @yield('content')
    </div>

    <div class="container content">
        @yield('middleContent')
    </div>

    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Auto Slug Generator -->
    <script>
        document.getElementById("categoryName")?.addEventListener("input", function() {
            let text = this.value.toLowerCase().trim();
            text = text.replace(/[^a-z0-9]+/g, "-");
            document.getElementById("categorySlug").value = text;
        });
    </script>

<!-- Description -->

<script>
    ClassicEditor
        .create(document.querySelector('#description'), {
            ckfinder: {
                uploadUrl: "{{ route('post.create').'?_token='.csrf_token() }}" // For image upload
            }
        })
        .catch(error => {
            console.error(error);
        });
</script>
</body>

</html>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Details</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- icon cdn --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background: #f5f7fa;
            font-family: "Segoe UI", sans-serif;
        }

        .blog-header {
            height: 350px;
            background-size: cover;
            background-position: center;
            border-radius: 15px;
        }

        .blog-content {
            margin-top: -100px;
        }

        .card-custom {
            border-radius: 15px;
            padding: 30px;
            background: white;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.1);
        }

        .author-box {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .blog-header {
                height: 220px;
            }

            .blog-content {
                margin-top: -60px;
            }
        }
    </style>
</head>

<body>

    <!-- Blog Hero Section -->
    <div class="container mt-4">
        <div class="blog-header" style="background-image: url('https://source.unsplash.com/1200x600/?blog,nature');">
        </div>
    </div>

    <!-- Blog Content -->
    <div class="container blog-content mb-5">
        @if ($posts->count() > 0)
            @foreach ($posts as $post)
                <div class="card-custom">

                    <h1 class="fw-bold mb-3">{{ $post->name }}</h1>

                    <div class="d-flex align-items-center mb-4 text-muted">
                        <span class="me-3"><i class="bi bi-calendar-check-fill"></i>&nbsp; {{ $post->updated_at }}</span>
                    </div>

                    <p>{!! $post->description !!}</p>

                </div>
            @endforeach
        @else
            <p class="text-center text-warning fw-50 bg-black p-3 text-2xl rounded-3">No Posts Yet!</p>
        @endif

        <!-- Author Box -->
        <div class="author-box mt-4 d-flex align-items-center">
            <img src="https://source.unsplash.com/100x100/?person" class="rounded-circle me-3" width="80"
                height="80">
            <div>
                <h5 class="fw-bold m-0">John Doe</h5>
                <p class="text-muted small mb-1">Tech Writer & Research Analyst</p>
                <span class="text-primary" style="cursor: pointer;">Follow Author →</span>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

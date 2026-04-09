<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>News Portal - Homepage</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f5f5f5;
        }

        /* Header */
        .top-header {
            background: #bb1919;
            padding: 12px 0;
        }

        .top-header h1 {
            color: #fff;
            font-weight: 700;
        }

        /* Category Menu */
        .category-bar {
            background: #a91717;
        }

        .category-bar a {
            color: #fff;
            padding: 12px 18px;
            text-decoration: none;
            display: inline-block;
            font-size: 15px;
            font-weight: 500;
        }

        .category-bar a:hover {
            background: #8e0f0f;
        }

        /* Card Styling */
        .news-card img {
            height: 160px;
            object-fit: cover;
            border-radius: 8px;
        }

        .news-card h5 {
            font-weight: 700;
        }

        .news-card p {
            color: #444;
        }

        /* Hero Section */
        .hero img {
            width: 100%;
            border-radius: 8px;
            height: 380px;
            object-fit: cover;
        }

        .hero-title {
            font-size: 32px;
            font-weight: 700;
        }

        .hero-desc {
            font-size: 17px;
            color: #444;
        }

        /* Footer */
        footer {
            background: #333;
            color: #ccc;
            padding: 25px 0;
        }
    </style>
</head>

<body>

    <!-- Top Header -->
    <div class="top-header text-center">
        <h1>NEWS PORTAL</h1>
    </div>

    <!-- Category Bar -->
    <div class="category-bar text-center">
        <a href="#">Home</a>
        <a href="#">World</a>
        <a href="#">Asia</a>
        <a href="#">Politics</a>
        <a href="#">Business</a>
        <a href="#">Tech</a>
        <a href="#">Entertainment</a>
        <a href="#">Health</a>
        <a href="#">Sports</a>
    </div>

    <!-- Hero Section -->
    <div class="container my-5">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="hero">
                    <img src="https://images.unsplash.com/photo-1504711434969-e33886168f5c" alt="">
                    <h2 class="hero-title mt-3">Global Leaders Meet to Discuss Climate Crisis</h2>
                    <p class="hero-desc">
                        Top world leaders gather to discuss carbon emission control, global warming, and renewable energy strategies.
                    </p>
                </div>
            </div>

            <!-- Side Headlines -->
            <div class="col-lg-4">
                <div class="p-3 bg-white shadow-sm rounded mb-3">
                    <h5 class="fw-bold">Top Headlines</h5>
                    <hr>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            🌍 Massive Earthquake Hits Japan, Hundreds Missing
                        </li>
                        <li class="mb-3">
                            💼 Stock Market Sees Sharp Rise After New Policy
                        </li>
                        <li class="mb-3">
                            ⚽ Ronaldo Scores Record-Breaking Goal in Match
                        </li>
                        <li class="mb-3">
                            🛸 NASA Confirms New Evidence of Water on Mars
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- NEWS CARDS -->
    <div class="container my-4">
        <h3 class="fw-bold mb-3">Latest News</h3>
        <div class="row g-4">

            <div class="col-md-4">
                <div class="news-card bg-white p-3 shadow-sm rounded">
                    <img src="https://images.unsplash.com/photo-1522199710521-72d69614c702" alt="">
                    <h5 class="mt-3">Tech Companies Race to Develop AI Tools</h5>
                    <p>Experts warn rapid AI growth may lead to ethical concerns and unemployment issues.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="news-card bg-white p-3 shadow-sm rounded">
                    <img src="https://images.unsplash.com/photo-1496307042754-b4aa456c4a2d" alt="">
                    <h5 class="mt-3">New Smartphone Brand Takes Market by Storm</h5>
                    <p>Affordable pricing and powerful features help the new brand become an instant hit.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="news-card bg-white p-3 shadow-sm rounded">
                    <img src="https://images.unsplash.com/photo-1495020689067-958852a7765e" alt="">
                    <h5 class="mt-3">Hollywood Announces New Sci-Fi Movie</h5>
                    <p>Biggest budget movie set to break all-time box office records.</p>
                </div>
            </div>

        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center">
        <p>© 2026 News Portal. All Rights Reserved.</p>
    </footer>

</body>

</html>
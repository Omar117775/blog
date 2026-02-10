<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories and Posts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            background-color: #343a40;
        }
        .navbar-nav .nav-link {
            color: white;
        }
        .navbar-nav .nav-link:hover {
            color: #ffc107;
        }
        .container {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-top: 30px;
        }
        .list-group-item {
            border: none;
        }
        h2 {
            color: #007bff;
        }
        .category-posts {
            margin-top: 30px;
        }
        .category-title {
            font-size: 1.5rem;
            font-weight: bold;
            color: #343a40;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Blog website</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    @foreach($categories as $category)
                        <li class="nav-item">
                            <a class="nav-link" href="#" onclick="filterPosts({{ $category->id }})">{{ $category->title }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <h1 class="text-center mb-4">Categories and Posts</h1>

        <!-- قسم المقالات بناءً على التصنيف المختار -->
        <div class="category-posts">
            <h2 class="category-title">All Posts</h2>
            <div class="row" id="posts-container">
                @foreach($posts as $post)
                    <div class="col-md-6 mb-4 post-item" data-category="{{ $post->category_id }}">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">{{ $post->title }}</h4>
                                <p class="card-text">{{ $post->description }}</p>
                                <p><strong>Category:</strong> {{ $post->category->title ?? 'No Category' }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Bootstrap JS, Popper.js, and jQuery -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js"></script>

    <script>
        // JavaScript للتفاعل مع التصنيفات وتصفية المقالات
        function filterPosts(categoryId) {
            const posts = document.querySelectorAll('.post-item');
            posts.forEach(post => {
                if (categoryId == 0 || post.getAttribute('data-category') == categoryId) {
                    post.style.display = 'block';
                } else {
                    post.style.display = 'none';
                }
            });

            const categoryTitle = document.querySelector('.category-title');
            const selectedCategory = categoryId == 0 ? 'All Posts' : document.querySelector(`.nav-link[onclick="filterPosts(${categoryId})"]`).textContent;
            categoryTitle.textContent = selectedCategory;
        }
    </script>

</body>
</html>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Ecommerce')
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <style>

        body {
            background: #f8f9fa;
            font-family: Arial, sans-serif;
        }

        .navbar {
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
        }

        .hero {
            min-height: 500px;
            display: flex;
            align-items: center;
            background:
                linear-gradient(
                    rgba(0,0,0,.55),
                    rgba(0,0,0,.55)
                ),
                url('https://images.unsplash.com/photo-1441986300917-64674bd600d8')
                center/cover;
        }

        .hero h1 {
            font-size: 4rem;
            font-weight: 800;
        }

        .product-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            transition: .3s;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0,0,0,.12);
        }

        .product-card img {
            height: 240px;
            object-fit: cover;
        }

        .category-card {
            border: none;
            border-radius: 18px;
            transition: .3s;
        }

        .category-card:hover {
            transform: translateY(-5px);
        }

        .section-title {
            font-weight: 800;
        }

        .btn-primary {
            border-radius: 30px;
            padding: 10px 25px;
        }

        footer {
            background: #111827;
            color: white;
        }

    </style>

    @stack('styles')

</head>

<body>

    @include('partials.navbar')

    @if(session('success'))

        <div class="container mt-3">

            <div class="alert alert-success alert-dismissible fade show">

                {{ session('success') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
                </button>

            </div>

        </div>

    @endif

    @if(session('error'))

        <div class="container mt-3">

            <div class="alert alert-danger alert-dismissible fade show">

                {{ session('error') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
                </button>

            </div>

        </div>

    @endif

    @yield('content')

    @include('partials.footer')

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    @stack('scripts')

</body>

</html>
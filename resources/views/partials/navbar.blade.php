<nav class="navbar navbar-expand-lg bg-white sticky-top">

    <div class="container">

        <a
            class="navbar-brand fw-bold fs-3"
            href="{{ route('home') }}"
        >
            <i class="bi bi-bag-heart-fill text-primary"></i>

            Ecommerce
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
        >

            <span class="navbar-toggler-icon"></span>

        </button>

        <div
            class="collapse navbar-collapse"
            id="mainNavbar"
        >

            <ul class="navbar-nav mx-auto">

                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="{{ route('home') }}"
                    >
                        Home
                    </a>

                </li>

                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="{{ route('products.index') }}"
                    >
                        Products
                    </a>

                </li>

            </ul>

            <div class="d-flex gap-2">

                <a
                    href="{{ route('cart.index') }}"
                    class="btn btn-outline-primary"
                >

                    <i class="bi bi-cart3"></i>

                    Cart

                    @if(count(session('cart', [])) > 0)

                        <span class="badge bg-danger">

                            {{ count(session('cart', [])) }}

                        </span>

                    @endif

                </a>

                <a
                    href="{{ route('admin.dashboard') }}"
                    class="btn btn-primary"
                >
                    Admin
                </a>

            </div>

        </div>

    </div>

</nav>
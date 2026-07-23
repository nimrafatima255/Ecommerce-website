<footer class="mt-5 py-5">

    <div class="container">

        <div class="row">

            <div class="col-md-4">

                <h4>
                    <i class="bi bi-bag-heart-fill"></i>
                    Ecommerce
                </h4>

                <p class="text-secondary">

                    Your trusted online shopping destination
                    for quality products.

                </p>

            </div>

            <div class="col-md-4">

                <h5>Quick Links</h5>

                <ul class="list-unstyled">

                    <li>
                        <a
                            href="{{ route('home') }}"
                            class="text-secondary text-decoration-none"
                        >
                            Home
                        </a>
                    </li>

                    <li>
                        <a
                            href="{{ route('products.index') }}"
                            class="text-secondary text-decoration-none"
                        >
                            Products
                        </a>
                    </li>

                    <li>
                        <a
                            href="{{ route('cart.index') }}"
                            class="text-secondary text-decoration-none"
                        >
                            Cart
                        </a>
                    </li>

                </ul>

            </div>

            <div class="col-md-4">

                <h5>Follow Us</h5>

                <div class="fs-3">

                    <i class="bi bi-facebook me-3"></i>

                    <i class="bi bi-instagram me-3"></i>

                    <i class="bi bi-twitter"></i>

                </div>

            </div>

        </div>

        <hr>

        <p class="text-center text-secondary mb-0">

            © {{ date('Y') }} Ecommerce.
            All rights reserved.

        </p>

    </div>

</footer>
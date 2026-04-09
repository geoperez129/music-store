<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music Store - Tu tienda de música</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="/" class="logo">
                    <i class="fas fa-music"></i>
                    <span>Music Store</span>
                </a>
                <nav class="nav">
                    <a href="/" class="nav-link active">Inicio</a>
                    <a href="#products" class="nav-link">Productos</a>
                    <a href="#categories" class="nav-link">Categorías</a>
                    <a href="#contact" class="nav-link">Contacto</a>
                </nav>
                <div class="header-actions">
                    <button class="search-btn" id="searchBtn">
                        <i class="fas fa-search"></i>
                    </button>
                    <button class="cart-btn" id="cartBtn">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count" id="cartCount">0</span>
                    </button>
                </div>
                <button class="menu-toggle" id="menuToggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
        <nav class="mobile-nav">
            <a href="/" class="mobile-nav-link">Inicio</a>
            <a href="#products" class="mobile-nav-link">Productos</a>
            <a href="#categories" class="mobile-nav-link">Categorías</a>
            <a href="#contact" class="mobile-nav-link">Contacto</a>
        </nav>
    </div>

    <!-- Cart Overlay -->
    <div class="cart-overlay"></div>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1 class="hero-title">Descubre el sonido perfecto</h1>
            <p class="hero-subtitle">Instrumentos musicales, equipo de audio y accesorios de alta calidad para músicos profesionales y entusiastas.</p>
            <div class="hero-buttons">
                <a href="#products" class="btn btn-primary">Ver Productos</a>
                <a href="#categories" class="btn btn-secondary">Explorar Categorías</a>
            </div>
        </div>
        <div class="hero-overlay"></div>
    </section>

    <!-- Categories Section -->
    <section class="section" id="categories">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Categorías</h2>
                <span class="section-link">Encuentra lo que buscas <i class="fas fa-arrow-right"></i></span>
            </div>
            <div class="categories-grid">
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-guitar"></i>
                    </div>
                    <h3 class="category-name">Guitarras</h3>
                    <span class="category-count">24 productos</span>
                </div>
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-microphone"></i>
                    </div>
                    <h3 class="category-name">Audio</h3>
                    <span class="category-count">18 productos</span>
                </div>
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-drum"></i>
                    </div>
                    <h3 class="category-name">Baterías</h3>
                    <span class="category-count">12 productos</span>
                </div>
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-keyboard"></i>
                    </div>
                    <h3 class="category-name">Teclados</h3>
                    <span class="category-count">15 productos</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="section bg-light" id="products">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Productos Destacados</h2>
                <span class="section-link">Ver todos <i class="fas fa-arrow-right"></i></span>
            </div>
            <div class="products-grid">
                <!-- Product 1 -->
                <div class="product-card" data-id="1">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1525201548942-d8732f6617a0?w=400" alt="Guitarra Acústica">
                        <div class="product-badge bestseller">Más Vendido</div>
                        <div class="product-actions">
                            <button class="product-action-btn" title="Ver detalles"><i class="fas fa-eye"></i></button>
                            <button class="product-action-btn add-to-cart" title="Añadir al carrito"><i class="fas fa-shopping-cart"></i></button>
                        </div>
                    </div>
                    <div class="product-info">
                        <span class="product-category">Guitarras</span>
                        <h3 class="product-name">Guitarra Acústica Professional</h3>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <span>(128)</span>
                        </div>
                        <div class="product-price">
                            <span class="price-current">$299.99</span>
                        </div>
                    </div>
                </div>

                <!-- Product 2 -->
                <div class="product-card" data-id="2">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1598653222000-6b7b7a552625?w=400" alt="Piano Digital">
                        <div class="product-badge sale">-20%</div>
                        <div class="product-actions">
                            <button class="product-action-btn" title="Ver detalles"><i class="fas fa-eye"></i></button>
                            <button class="product-action-btn add-to-cart" title="Añadir al carrito"><i class="fas fa-shopping-cart"></i></button>
                        </div>
                    </div>
                    <div class="product-info">
                        <span class="product-category">Teclados</span>
                        <h3 class="product-name">Piano Digital 88 Teclas</h3>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                            <span>(86)</span>
                        </div>
                        <div class="product-price">
                            <span class="price-old">$1,249.99</span>
                            <span class="price-current">$999.99</span>
                        </div>
                    </div>
                </div>

                <!-- Product 3 -->
                <div class="product-card" data-id="3">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1519892300165-cb5542fb47c7?w=400" alt="Batería Acústica">
                        <div class="product-actions">
                            <button class="product-action-btn" title="Ver detalles"><i class="fas fa-eye"></i></button>
                            <button class="product-action-btn add-to-cart" title="Añadir al carrito"><i class="fas fa-shopping-cart"></i></button>
                        </div>
                    </div>
                    <div class="product-info">
                        <span class="product-category">Baterías</span>
                        <h3 class="product-name">Batería Acústica 5 Piezas</h3>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span>(64)</span>
                        </div>
                        <div class="product-price">
                            <span class="price-current">$749.99</span>
                        </div>
                    </div>
                </div>

                <!-- Product 4 -->
                <div class="product-card" data-id="4">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?w=400" alt="Micrófono Profesional">
                        <div class="product-badge">Nuevo</div>
                        <div class="product-actions">
                            <button class="product-action-btn" title="Ver detalles"><i class="fas fa-eye"></i></button>
                            <button class="product-action-btn add-to-cart" title="Añadir al carrito"><i class="fas fa-shopping-cart"></i></button>
                        </div>
                    </div>
                    <div class="product-info">
                        <span class="product-category">Audio</span>
                        <h3 class="product-name">Micrófono Condenser USB</h3>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <span>(203)</span>
                        </div>
                        <div class="product-price">
                            <span class="price-current">$149.99</span>
                        </div>
                    </div>
                </div>

                <!-- Product 5 -->
                <div class="product-card" data-id="5">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1550291652-6ea9114a47b1?w=400" alt="Guitarra Eléctrica">
                        <div class="product-actions">
                            <button class="product-action-btn" title="Ver detalles"><i class="fas fa-eye"></i></button>
                            <button class="product-action-btn add-to-cart" title="Añadir al carrito"><i class="fas fa-shopping-cart"></i></button>
                        </div>
                    </div>
                    <div class="product-info">
                        <span class="product-category">Guitarras</span>
                        <h3 class="product-name">Guitarra Eléctrica Strat Style</h3>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                            <span>(92)</span>
                        </div>
                        <div class="product-price">
                            <span class="price-current">$449.99</span>
                        </div>
                    </div>
                </div>

                <!-- Product 6 -->
                <div class="product-card" data-id="6">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1564186763535-ebb21ef5277f?w=400" alt="Audífonos">
                        <div class="product-badge sale">-15%</div>
                        <div class="product-actions">
                            <button class="product-action-btn" title="Ver detalles"><i class="fas fa-eye"></i></button>
                            <button class="product-action-btn add-to-cart" title="Añadir al carrito"><i class="fas fa-shopping-cart"></i></button>
                        </div>
                    </div>
                    <div class="product-info">
                        <span class="product-category">Audio</span>
                        <h3 class="product-name">Audífonos Studio Pro</h3>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span>(156)</span>
                        </div>
                        <div class="product-price">
                            <span class="price-old">$199.99</span>
                            <span class="price-current">$169.99</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section">
        <div class="container">
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h3 class="feature-title">Envío Gratis</h3>
                    <p class="feature-desc">En pedidos mayores a $99</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="feature-title">Garantía</h3>
                    <p class="feature-desc">2 años de garantía</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-undo"></i>
                    </div>
                    <h3 class="feature-title">Devolución</h3>
                    <p class="feature-desc">30 días sin costo</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3 class="feature-title">Soporte 24/7</h3>
                    <p class="feature-desc">Siempre disponibles</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter" id="contact">
        <div class="container">
            <div class="newsletter-content">
                <h2 class="newsletter-title">Únete a nuestro Newsletter</h2>
                <p class="newsletter-desc">Recibe ofertas exclusivas y las últimas novedades en instrumentos musicales.</p>
                <form class="newsletter-form" id="newsletterForm">
                    <input type="email" placeholder="Tu correo electrónico" required>
                    <button type="submit" class="btn btn-primary">Suscribirse</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <a href="/" class="logo">
                        <i class="fas fa-music"></i>
                        <span>Music Store</span>
                    </a>
                    <p style="color: rgba(255,255,255,0.7); margin-top: 15px; font-size: 0.95rem;">
                        Tu destino para instrumentos musicales de calidad profesional.
                    </p>
                    <div class="footer-social">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h4>Enlaces Rápidos</h4>
                    <ul>
                        <li><a href="#">Inicio</a></li>
                        <li><a href="#products">Productos</a></li>
                        <li><a href="#categories">Categorías</a></li>
                        <li><a href="#contact">Contacto</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Categorías</h4>
                    <ul>
                        <li><a href="#">Guitarras</a></li>
                        <li><a href="#">Baterías</a></li>
                        <li><a href="#">Teclados</a></li>
                        <li><a href="#">Audio</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Contacto</h4>
                    <ul>
                        <li><a href="#"><i class="fas fa-map-marker-alt"></i> Calle Musical 123</a></li>
                        <li><a href="#"><i class="fas fa-phone"></i> +52 123 456 7890</a></li>
                        <li><a href="#"><i class="fas fa-envelope"></i> info@musicstore.com</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Music Store. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Cart Sidebar -->
    <div class="cart-sidebar" id="cartSidebar">
        <div class="cart-header">
            <h3>Carrito de Compras</h3>
            <button class="cart-close" id="cartClose">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="cart-items" id="cartItems">
            <!-- Cart items will be rendered here -->
        </div>
        <div class="cart-footer">
            <div class="cart-total">
                <span>Total:</span>
                <strong id="cartTotal">$0.00</strong>
            </div>
            <div class="cart-actions">
                <a href="#" class="btn-checkout">Proceder al Pago</a>
                <button class="btn-clear-cart" id="clearCart">Vaciar Carrito</button>
            </div>
        </div>
    </div>

    <!-- Search Modal -->
    <div class="search-modal" id="searchModal">
        <div class="search-container">
            <div class="search-box">
                <div class="search-input-wrapper">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Buscar productos..." id="searchInput">
                    <button class="search-close" id="searchClose">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="toast" id="toast">
        <div class="toast-content">
            <i class="fas fa-check-circle"></i>
            <span id="toastMessage">Producto añadido al carrito</span>
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>

<?php require __DIR__ . '/ajax.php' ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-0LY0HY7L01"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-0LY0HY7L01');
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Regal Bag Collection - Discover heritage leather bags, designer satchels, sustainable luxury alternatives, and artisan craftsmanship guides.">
    <title>Regal Bag Collection | Heritage Leather Goods & Designer Handbags</title>
    
    <!-- CSS Stylesheet -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Header Navigation -->
    <header>
        <nav class="navbar">
            <a href="index.php" class="logo">Regal<span>Collection</span></a>
            <ul class="nav-links">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="collections.html">Collections</a></li>
                <li><a href="blog/index.html">Blogs</a></li>
                <li><a href="privacy-policy.html">Privacy Policy</a></li>
                <li><a href="terms.html">Terms & Conditions</a></li>
            </ul>
            <button class="menu-btn" aria-label="Toggle Navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </nav>
    </header>

    <!-- Main Content -->
    <main>
        
        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content reveal-item">
                <span class="hero-badge">Artisan Leather Goods</span>
                <h1>Heritage Leather. Crafted for Generations.</h1>
                <p class="hero-desc">Discover our collection of hand-stitched, vegetable-tanned leather handbags and travel goods. Built on centuries-old Italian tannery traditions, designed for modern silhouettes.</p>
                <div class="hero-btns">
                    <a href="collections.html" class="btn btn-primary">Explore Collection</a>
                    <a href="blog/index.html" class="btn btn-secondary">Read Journal</a>
                </div>
            </div>
            <div class="hero-image-wrapper reveal-item">
                <div class="hero-image-container">
                    <img src="https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&q=80&w=800" alt="Luxury close up of brown textured leather bag details" loading="lazy">
                </div>
            </div>
        </section>

        <!-- Collections Section -->
        <section id="collections">
            <div class="section-title reveal-item">
                <h2>The Atelier Collections</h2>
                <p>Meticulously hand-cut, burnished, and saddle-stitched to project timeless visual authority.</p>
            </div>
            
            <div class="features-grid">
                <!-- Collection 1 -->
                <div class="luxury-card reveal-item">
                    <div class="feature-img-wrapper">
                        <span class="feature-badge">Calfskin</span>
                        <img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&q=80&w=600" alt="Terracotta premium calfskin tote bag" loading="lazy">
                    </div>
                    <div class="feature-content">
                        <h3>The Heritage Tote</h3>
                        <p class="luxury-desc">Designed with structural full-grain calfskin leather, raw burnished edges, and hand-waxed double-saddle stitching. A perfect everyday luxury companion.</p>
                    </div>
                </div>

                <!-- Collection 2 -->
                <div class="luxury-card reveal-item">
                    <div class="feature-img-wrapper">
                        <span class="feature-badge">Artisan</span>
                        <img src="https://images.unsplash.com/photo-1594223274512-ad4803739b7c?auto=format&fit=crop&q=80&w=600" alt="Classic structured black leather satchel bag" loading="lazy">
                    </div>
                    <div class="feature-content">
                        <h3>The Classic Satchel</h3>
                        <p class="luxury-desc">Crafted from ancient Tuscan vegetable-tanned shoulder hide, fitted with custom solid-brass hardware fixtures, and lined with soft organic cotton canvas.</p>
                    </div>
                </div>

                <!-- Collection 3 -->
                <div class="luxury-card reveal-item">
                    <div class="feature-img-wrapper">
                        <span class="feature-badge">Heritage</span>
                        <img src="https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&q=80&w=600" alt="Artisan leather and canvas travel duffle bag" loading="lazy">
                    </div>
                    <div class="feature-content">
                        <h3>The Atelier Duffle</h3>
                        <p class="luxury-desc">A premium travel duffle pairing heavyweight waterproof canvas with premium bridle leather handles, solid copper rivets, and a reinforced base.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Newsletter Section -->
        <section class="newsletter-section reveal-item">
            <div class="luxury-card newsletter-box">
                <h2>Join the Registry</h2>
                <p>Subscribe to receive early access to seasonal capsule drops, behind-the-scenes tannery journals, and leather preservation toolkits.</p>
                <form class="newsletter-form" onsubmit="event.preventDefault(); alert('Welcome to the Regal Collection Registry!');">
                    <input type="email" class="newsletter-input" placeholder="Enter your email address" required aria-label="Email address">
                    <button type="submit" class="btn btn-accent">Subscribe</button>
                </form>
            </div>
        </section>

        <!-- Blog Highlights Section -->
        <section class="recent-blogs">
            <div class="section-title reveal-item">
                <h2>From the Atelier Journal</h2>
                <p>In-depth insights into leather heritage, sustainable materials, and styling guides.</p>
            </div>
            
            <div class="blog-grid">
                <!-- Blog 1 -->
                <div class="luxury-card blog-card reveal-item">
                    <span class="blog-tag">Preservation</span>
                    <h3>Preserving Heritage: Guide to Luxury Leather Bag Care</h3>
                    <p class="blog-excerpt">Discover how correct conditioning, storage layouts, and weatherproofing treatments preserve leather hides for generations.</p>
                    <a href="blog/leather-care.html" class="blog-link">Read Article &rarr;</a>
                </div>

                <!-- Blog 2 -->
                <div class="luxury-card blog-card reveal-item">
                    <span class="blog-tag">Fashion history</span>
                    <h3>Carrying History: The Evolution of the Designer Handbag</h3>
                    <p class="blog-excerpt">Explore the socio-cultural journey of handbags from utilitarian coin purses to elite global fashion statements.</p>
                    <a href="blog/handbag-evolution.html" class="blog-link">Read Article &rarr;</a>
                </div>

                <!-- Blog 3 -->
                <div class="luxury-card blog-card reveal-item">
                    <span class="blog-tag">Eco-Luxury</span>
                    <h3>Eco-Luxury: Sustainable Materials in Designer Bags</h3>
                    <p class="blog-excerpt">How material science, pineapple leaf fibers, and bio-derived mycelium leathers are restructuring modern bag design.</p>
                    <a href="blog/eco-luxury.html" class="blog-link">Read Article &rarr;</a>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 4rem;" class="reveal-item">
                <a href="blog/index.html" class="btn btn-secondary">View All Journal Articles</a>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-col" style="flex: 1.5;">
                <a href="index.php" class="logo" style="margin-bottom: 1.5rem; display: inline-block;">Regal<span>Collection</span></a>
                <p>Regal Bag Collection celebrates classic Italian leathercraft, structural modern silhouettes, and sustainable material sciences. We build for longevity and visual authority.</p>
            </div>
            <div class="footer-col">
                <h4>Menu</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="collections.html">Collections</a></li>
                    <li><a href="blog/index.html">Blogs / Journal</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Compliance</h4>
                <ul>
                    <li><a href="privacy-policy.html">Privacy Policy</a></li>
                    <li><a href="terms.html">Terms & Conditions</a></li>
                    <li><a href="disclaimer.html">Disclaimer</a></li>
                    <li><a href="cookies.html">Cookies Policy</a></li>
                </ul>
            </div>
            <div class="footer-col" style="flex: 1.2;">
                <h4>Atelier Details</h4>
                <p><strong>Address:</strong><br>181 Mercer Street, New York, NY 10012, United States</p>
                <p><strong>Phone:</strong><br>+1-888-777-5845</p>
                <p><strong>Email:</strong><br>concierge@regalbagcollection.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Regal Bag Collection. All rights reserved.</p>
            <div class="footer-bottom-links">
                <a href="privacy-policy.html">Privacy Policy</a>
                <a href="terms.html">Terms</a>
                <a href="cookies.html">Cookies</a>
            </div>
        </div>
    </footer>

    <!-- Cookie Consent Popup Banner -->
    <div class="cookie-banner" id="cookieConsentBanner">
        <h4 class="cookie-title">We Value Your Privacy</h4>
        <p class="cookie-text">We use cookies to analyze web traffic metrics, verify shopping security, and deliver personalized luxury recommendations. By clicking "Accept All", you agree to our policies.</p>
        <div class="cookie-btns">
            <button class="btn btn-primary" id="acceptCookiesBtn">Accept All</button>
            <button class="btn btn-secondary" id="rejectCookiesBtn">Reject</button>
        </div>
    </div>

    <!-- JS Scripts -->
    <script src="script.js"></script>
</body>
</html>

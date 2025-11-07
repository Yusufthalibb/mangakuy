<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mangakuy - Discover Your Next Favorite Manga</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --color-bg: #ffffff;
            --color-fg: #000000;
            --color-border: #e0e0e0;
            --color-hover: #f5f5f5;
            --color-text-secondary: #666666;
            --color-text-tertiary: #999999;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: var(--color-bg);
            color: var(--color-fg);
            line-height: 1.6;
        }

        /* Header */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: var(--color-bg);
            border-bottom: 2px solid var(--color-fg);
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .header.scrolled {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 70px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--color-fg);
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: var(--color-fg);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 20px;
            color: var(--color-bg);
        }

        .logo-text {
            font-size: 24px;
            font-weight: 900;
            letter-spacing: -1px;
        }

        .nav {
            display: flex;
            gap: 32px;
            align-items: center;
        }

        .nav-link {
            text-decoration: none;
            color: var(--color-text-secondary);
            font-weight: 600;
            font-size: 15px;
            transition: color 0.2s ease;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--color-fg);
            transition: width 0.3s ease;
        }

        .nav-link:hover {
            color: var(--color-fg);
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .nav-link.active {
            color: var(--color-fg);
        }

        .nav-link.active::after {
            width: 100%;
        }

        /* Hero Section */
        .hero {
            margin-top: 70px;
            padding: 100px 20px 80px;
            background: var(--color-bg);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: repeating-linear-gradient(
                90deg,
                var(--color-fg) 0px,
                var(--color-fg) 20px,
                transparent 20px,
                transparent 40px
            );
        }

        .hero-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .hero-text h1 {
            font-size: 64px;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 24px;
            letter-spacing: -2px;
        }

        .hero-highlight {
            position: relative;
            display: inline-block;
        }

        .hero-highlight::after {
            content: '';
            position: absolute;
            bottom: 8px;
            left: 0;
            right: 0;
            height: 16px;
            background: var(--color-fg);
            opacity: 0.15;
            z-index: -1;
        }

        .hero-description {
            font-size: 18px;
            color: var(--color-text-secondary);
            margin-bottom: 40px;
            line-height: 1.8;
        }

        .hero-buttons {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 16px 32px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            font-size: 16px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background: var(--color-fg);
            color: var(--color-bg);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
        }

        .btn-secondary {
            background: var(--color-bg);
            color: var(--color-fg);
            border: 2px solid var(--color-fg);
        }

        .btn-secondary:hover {
            background: var(--color-fg);
            color: var(--color-bg);
        }

        .hero-visual {
            position: relative;
            display: flex;
            gap: 20px;
        }

        .manga-stack {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .manga-card {
            width: 200px;
            height: 280px;
            background: var(--color-hover);
            border: 2px solid var(--color-border);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            position: relative;
        }

        .manga-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.15);
            border-color: var(--color-fg);
        }

        .manga-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, transparent 0%, rgba(0,0,0,0.05) 100%);
        }

        .stack-1 .manga-card:nth-child(2) {
            margin-left: 40px;
        }

        .stack-2 {
            margin-top: 40px;
        }

        .stack-2 .manga-card:nth-child(1) {
            margin-left: 40px;
        }

        /* Features Section */
        .features {
            padding: 80px 20px;
            background: var(--color-hover);
            border-top: 2px solid var(--color-border);
            border-bottom: 2px solid var(--color-border);
        }

        .features-content {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-tag {
            display: inline-block;
            padding: 6px 16px;
            background: var(--color-fg);
            color: var(--color-bg);
            border-radius: 50px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 16px;
        }

        .section-title {
            font-size: 48px;
            font-weight: 900;
            margin-bottom: 16px;
            letter-spacing: -1px;
        }

        .section-description {
            font-size: 18px;
            color: var(--color-text-secondary);
            max-width: 600px;
            margin: 0 auto;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
        }

        .feature-card {
            background: var(--color-bg);
            border: 2px solid var(--color-border);
            border-radius: 12px;
            padding: 40px 32px;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            border-color: var(--color-fg);
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: var(--color-fg);
            color: var(--color-bg);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
        }

        .feature-title {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .feature-description {
            color: var(--color-text-secondary);
            line-height: 1.7;
        }

        /* Stats Section */
        .stats {
            padding: 80px 20px;
            background: var(--color-fg);
            color: var(--color-bg);
        }

        .stats-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 56px;
            font-weight: 900;
            line-height: 1;
            margin-bottom: 12px;
        }

        .stat-label {
            font-size: 16px;
            opacity: 0.8;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        /* CTA Section */
        .cta {
            padding: 100px 20px;
            background: var(--color-bg);
            position: relative;
        }

        .cta::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            max-width: 1100px;
            height: 2px;
            background: var(--color-border);
        }

        .cta-content {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }

        .cta-title {
            font-size: 52px;
            font-weight: 900;
            margin-bottom: 24px;
            letter-spacing: -1px;
        }

        .cta-description {
            font-size: 20px;
            color: var(--color-text-secondary);
            margin-bottom: 40px;
            line-height: 1.8;
        }

        /* Footer */
        .footer {
            background: var(--color-fg);
            color: var(--color-bg);
            padding: 60px 20px 30px;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 60px;
            margin-bottom: 40px;
        }

        .footer-brand {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .footer-description {
            opacity: 0.7;
            line-height: 1.8;
        }

        .footer-section h4 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .footer-link {
            color: var(--color-bg);
            text-decoration: none;
            opacity: 0.7;
            transition: opacity 0.2s ease;
        }

        .footer-link:hover {
            opacity: 1;
        }

        .footer-bottom {
            max-width: 1200px;
            margin: 0 auto;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
            opacity: 0.6;
            font-size: 14px;
        }

        /* Mobile Menu */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 8px;
        }

        .mobile-menu-btn span {
            display: block;
            width: 24px;
            height: 2px;
            background: var(--color-fg);
            margin: 5px 0;
            transition: 0.3s;
        }

        /* Responsive */
        @media (max-width: 968px) {
            .nav {
                display: none;
            }

            .mobile-menu-btn {
                display: block;
            }

            .hero-content {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .hero-text h1 {
                font-size: 48px;
            }

            .hero-visual {
                justify-content: center;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .stats-content {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-content {
                grid-template-columns: 1fr 1fr;
                gap: 40px;
            }
        }

        @media (max-width: 640px) {
            .header-content {
                height: 60px;
            }

            .logo-text {
                font-size: 20px;
            }

            .logo-icon {
                width: 36px;
                height: 36px;
                font-size: 18px;
            }

            .hero {
                padding: 60px 20px 50px;
            }

            .hero-text h1 {
                font-size: 36px;
            }

            .hero-description {
                font-size: 16px;
            }

            .hero-visual {
                display: none;
            }

            .section-title {
                font-size: 32px;
            }

            .stats-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .stat-number {
                font-size: 42px;
            }

            .cta-title {
                font-size: 36px;
            }

            .cta-description {
                font-size: 16px;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }
    </style>
</head>
<body>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content">
            <div class="hero-text">
                <h1>
                    Discover Your <span class="hero-highlight">Next Favorite</span> Manga
                </h1>
                <p class="hero-description">
                    Explore thousands of manga titles, from timeless classics to the latest releases. 
                    Find detailed information, ratings, and recommendations all in one place.
                </p>
                <div class="hero-buttons">
                    <a href="http://localhost/mangakuy/mangalist" class="btn btn-primary">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                        Start Exploring
                    </a>
                    <a href="http://localhost/mangakuy/top" class="btn btn-secondary">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                        Top Rated
                    </a>
                </div>
            </div>
            <!-- <div class="hero-visual">
                <div class="manga-stack stack-1">
                    <div class="manga-card">
                        <img src="https://cdn.myanimelist.net/images/manga/1/259070l.jpg" alt="">
                    </div>
                    <div class="manga-card"><img src="https://cdn.myanimelist.net/images/manga/3/336950l.jpg" alt=""></div>
                </div>
                <div class="manga-stack stack-2">
                    <div class="manga-card"><img src="https://cdn.myanimelist.net/images/manga/2/253146l.jpg" alt=""></div>
                    <div class="manga-card"><img src="https://cdn.myanimelist.net/images/manga/1/265768l.jpg" alt=""></div>
                </div>
            </div> -->
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="features-content">  
            <div class="section-header">
                <span class="section-tag">Features</span>
                <h2 class="section-title">Everything You Need</h2>
                <p class="section-description">
                    Powerful features to help you discover, track, and enjoy your manga collection
                </p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                    </div>
                    <h3 class="feature-title">Advanced Search</h3>
                    <p class="feature-description">
                        Find exactly what you're looking for with powerful filters by genre, author, year, and more.
                    </p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                    </div>
                    <h3 class="feature-title">Community Ratings</h3>
                    <p class="feature-description">
                        See what other readers think with comprehensive ratings and reviews from the community.
                    </p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                        </svg>
                    </div>
                    <h3 class="feature-title">Detailed Info</h3>
                    <p class="feature-description">
                        Access comprehensive manga details including synopsis, characters, authors, and publication info.
                    </p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <h3 class="feature-title">Author Profiles</h3>
                    <p class="feature-description">
                        Explore manga creators' complete works and discover more titles from your favorite authors.
                    </p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"></path>
                        </svg>
                    </div>
                    <h3 class="feature-title">Quick Updates</h3>
                    <p class="feature-description">
                        Stay up to date with the latest manga releases and trending titles in real-time.
                    </p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="7" height="7"></rect>
                            <rect x="14" y="3" width="7" height="7"></rect>
                            <rect x="14" y="14" width="7" height="7"></rect>
                            <rect x="3" y="14" width="7" height="7"></rect>
                        </svg>
                    </div>
                    <h3 class="feature-title">Genre Explorer</h3>
                    <p class="feature-description">
                        Browse through extensive genre collections from action and adventure to romance and slice of life.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="stats-content">
            <div class="stat-item">
                <div class="stat-number">10K+</div>
                <div class="stat-label">Manga Titles</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">500+</div>
                <div class="stat-label">Authors</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">50+</div>
                <div class="stat-label">Genres</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">24/7</div>
                <div class="stat-label">Available</div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="cta-content">
            <h2 class="cta-title">Ready to Start Your Journey?</h2>
            <p class="cta-description">
                Join thousands of manga enthusiasts exploring the best titles. 
                Start discovering your next favorite story today.
            </p>
            <div class="hero-buttons">
                <a href="#browse" class="btn btn-primary">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                    Get Started Now
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-brand">
                <div class="footer-logo">
                    <div class="logo-icon">M</div>
                    <span class="logo-text">Mangakuy</span>
                </div>
                <p class="footer-description">
                    Your ultimate destination for discovering and exploring manga. 
                    Find your next favorite story with comprehensive information and community ratings.
                </p>
            </div>
            <div class="footer-section">
                <h4>Explore</h4>
                <div class="footer-links">
                    <a href="#browse" class="footer-link">Browse Manga</a>
                    <a href="#top-manga" class="footer-link">Top Rated</a>
                    <a href="#genres" class="footer-link">Genres</a>
                    <a href="#authors" class="footer-link">Authors</a>
                </div>
            </div>
            <div class="footer-section">
                <h4>Resources</h4>
                <div class="footer-links">
                    <a href="#" class="footer-link">API Documentation</a>
                    <a href="#" class="footer-link">Help Center</a>
                    <a href="#" class="footer-link">Contact Us</a>
                    <a href="#" class="footer-link">FAQ</a>
                </div>
            </div>
            <div class="footer-section">
                <h4>Legal</h4>
                <div class="footer-links">
                    <a href="#" class="footer-link">Privacy Policy</a>
                    <a href="#" class="footer-link">Terms of Service</a>
                    <a href="#" class="footer-link">Cookie Policy</a>
                    <a href="#" class="footer-link">Disclaimer</a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Mangakuy. All rights reserved. Data provided by MyAnimeList API.</p>
        </div>
    </footer>

    <script>
        // Header scroll effect
        window.addEventListener('scroll', () => {
            const header = document.getElementById('header');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Smooth scroll for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const headerOffset = 70;
                    const elementPosition = target.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Active nav link on scroll
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.nav-link');

        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (pageYOffset >= (sectionTop - 200)) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href').slice(1) === current) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mangakuy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="navbar" id="navbar">
        <div class="container nav-container">
            <div class="nav-left">
                <a href="<?php echo BASE_URL; ?>" class="nav-logo">
                    <div class="logo-icon">M</div>
                    <span class="logo-text">Mangakuy</span>
                </a>
                <nav class="nav-links">
                    <a href="<?php echo BASE_URL; ?>" class="nav-link">Home</a>
                    <a href="<?php echo BASE_URL; ?>mangalist" class="nav-link">Manga List</a>
                    <a href="<?php echo BASE_URL; ?>top" class="nav-link">Top Manga</a>
                </nav>
            </div>
            
            <div class="nav-right">
                <form class="search-form" action="<?php echo BASE_URL; ?>search" method="GET">
                    <div class="search-wrapper">
                        <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                        <input type="text" name="q" class="search-input" placeholder="Search manga..." required>
                        <button type="submit" class="search-button">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>
                </form>
                
                <button class="mobile-menu-toggle" aria-label="Toggle menu">
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                </button>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div class="mobile-menu">
            <nav class="mobile-nav-links">
                <a href="<?php echo BASE_URL; ?>" class="mobile-nav-link">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    </svg>
                    Home
                </a>
                <a href="<?php echo BASE_URL; ?>mangalist" class="mobile-nav-link">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                    Manga List
                </a>
                <a href="<?php echo BASE_URL; ?>top" class="mobile-nav-link">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    Top Manga
                </a>
            </nav>
            <form class="mobile-search-form" action="<?php echo BASE_URL; ?>search" method="GET">
                <div class="search-wrapper">
                    <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                    <input type="text" name="q" class="search-input" placeholder="Search manga..." required>
                </div>
            </form>
        </div>
    </header>
    <main>

<style>
/* ==== Global Reset ==== */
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
    font-family: 'Inter', sans-serif;
    background: #fafafa;
    color: #222;
}

/* ==== Navbar ==== */
.navbar {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    width: 100%;
    background: var(--color-bg);
    border-bottom: 2px solid var(--color-fg);
    z-index: 1000;
    transition: all 0.3s ease;
}

.navbar.scrolled {
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.nav-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: 70px;
}

/* ==== Left Section ==== */
.nav-left {
    display: flex;
    align-items: center;
    gap: 40px;
}

/* Logo */
.nav-logo {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    color: var(--color-fg);
    transition: all 0.3s ease;
}

.nav-logo:hover {
    transform: scale(1.02);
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
    transition: all 0.3s ease;
}

.nav-logo:hover .logo-icon {
    border-radius: 12px;
    transform: rotate(-5deg);
}

.logo-text {
    font-size: 24px;
    font-weight: 900;
    letter-spacing: -1px;
}

/* ==== Nav Links ==== */
.nav-links {
    display: flex;
    align-items: center;
    gap: 32px;
}

.nav-link {
    text-decoration: none;
    color: var(--color-text-secondary);
    font-weight: 600;
    font-size: 15px;
    transition: color 0.2s ease;
    position: relative;
    padding: 4px 0;
}

.nav-link::after {
    content: '';
    position: absolute;
    bottom: 0;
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

/* ==== Right Section ==== */
.nav-right {
    display: flex;
    align-items: center;
    gap: 20px;
}

/* ==== Search Form ==== */
.search-form {
    position: relative;
}

.search-wrapper {
    display: flex;
    align-items: center;
    background: var(--color-hover);
    border: 2px solid var(--color-border);
    border-radius: 50px;
    padding: 8px 16px;
    transition: all 0.3s ease;
    min-width: 280px;
}

.search-wrapper:focus-within {
    background: var(--color-bg);
    border-color: var(--color-fg);
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
}

.search-icon {
    stroke: var(--color-text-tertiary);
    flex-shrink: 0;
    transition: stroke 0.3s ease;
}

.search-wrapper:focus-within .search-icon {
    stroke: var(--color-fg);
}

.search-input {
    border: none;
    background: transparent;
    outline: none;
    padding: 6px 12px;
    font-size: 14px;
    font-weight: 500;
    width: 100%;
    color: var(--color-fg);
}

.search-input::placeholder {
    color: var(--color-text-tertiary);
}

.search-button {
    border: none;
    background: var(--color-fg);
    color: var(--color-bg);
    cursor: pointer;
    padding: 6px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    flex-shrink: 0;
}

.search-button:hover {
    transform: scale(1.1);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}

/* ==== Mobile Menu Toggle ==== */
.mobile-menu-toggle {
    display: none;
    background: none;
    border: 2px solid var(--color-fg);
    cursor: pointer;
    padding: 8px;
    border-radius: 8px;
    flex-direction: column;
    gap: 4px;
    transition: all 0.3s ease;
}

.mobile-menu-toggle:hover {
    background: var(--color-fg);
}

.hamburger-line {
    display: block;
    width: 24px;
    height: 2px;
    background: var(--color-fg);
    transition: all 0.3s ease;
}

.mobile-menu-toggle:hover .hamburger-line {
    background: var(--color-bg);
}

.mobile-menu-toggle.active .hamburger-line:nth-child(1) {
    transform: rotate(45deg) translateY(9px);
}

.mobile-menu-toggle.active .hamburger-line:nth-child(2) {
    opacity: 0;
}

.mobile-menu-toggle.active .hamburger-line:nth-child(3) {
    transform: rotate(-45deg) translateY(-9px);
}

/* ==== Mobile Menu ==== */
.mobile-menu {
    display: none;
    background: var(--color-bg);
    border-top: 2px solid var(--color-border);
    padding: 20px;
    animation: slideDown 0.3s ease;
}

.mobile-menu.active {
    display: block;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.mobile-nav-links {
    display: flex;
    flex-direction: column;
    gap: 4px;
    margin-bottom: 20px;
}

.mobile-nav-link {
    color: var(--color-text-secondary);
    text-decoration: none;
    font-weight: 600;
    padding: 14px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    border-radius: 8px;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.mobile-nav-link:hover,
.mobile-nav-link.active {
    color: var(--color-fg);
    background: var(--color-hover);
    border-color: var(--color-border);
}

.mobile-nav-link svg {
    flex-shrink: 0;
}

/* Mobile Search */
.mobile-search-form {
    margin-top: 16px;
}

.mobile-search-form .search-wrapper {
    background: var(--color-hover);
    border: 2px solid var(--color-border);
    border-radius: 50px;
    padding: 10px 16px;
    min-width: 100%;
}

.mobile-search-form .search-wrapper:focus-within {
    background: var(--color-bg);
    border-color: var(--color-fg);
}

.mobile-search-form .search-input {
    font-size: 15px;
}

/* ==== Main Content Spacing ==== */
main {
    margin-top: 70px;
}

/* ==== Responsive ==== */
@media (max-width: 968px) {
    .nav-container {
        height: 65px;
    }

    .nav-links {
        display: none;
    }

    .search-form {
        display: none;
    }

    .mobile-menu-toggle {
        display: flex;
    }

    .logo-text {
        font-size: 20px;
    }

    .logo-icon {
        width: 36px;
        height: 36px;
        font-size: 18px;
    }
}

@media (max-width: 640px) {
    .nav-container {
        height: 60px;
        padding: 0 16px;
    }

    .nav-left {
        gap: 16px;
    }

    .logo-text {
        font-size: 18px;
    }

    .logo-icon {
        width: 32px;
        height: 32px;
        font-size: 16px;
    }

    .mobile-menu {
        padding: 16px;
    }

    main {
        margin-top: 60px;
    }
}

/* ==== Utility ==== */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}
</style>

<script>
    // Mobile menu toggle
    const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
    const mobileMenu = document.querySelector('.mobile-menu');

    mobileMenuToggle.addEventListener('click', () => {
        mobileMenuToggle.classList.toggle('active');
        mobileMenu.classList.toggle('active');
    });

    // Close mobile menu when clicking outside
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.navbar')) {
            mobileMenuToggle.classList.remove('active');
            mobileMenu.classList.remove('active');
        }
    });

    // Header scroll effect
    window.addEventListener('scroll', () => {
        const navbar = document.getElementById('navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Active link detection
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-link, .mobile-nav-link');
    
    navLinks.forEach(link => {
        const linkPath = new URL(link.href).pathname;
        if (currentPath === linkPath || (linkPath !== '/' && currentPath.includes(linkPath))) {
            link.classList.add('active');
        }
    });
</script> 
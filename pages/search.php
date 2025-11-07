<div class="search-results-hero">
    <div class="container">
        <?php
        $query = isset($_GET['q']) ? clean($_GET['q']) : '';
        ?>
        
        <?php if ($query): ?>
            <div class="search-header">
                <div class="search-breadcrumb">
                    <a href="<?php echo BASE_URL; ?>" class="breadcrumb-link">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        </svg>
                        Home
                    </a>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 18l6-6-6-6"/>
                    </svg>
                    <span class="breadcrumb-current">Search Results</span>
                </div>
                
                <h1 class="search-title">Search Results</h1>
                <div class="search-query-display">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                    <div class="query-info">
                        <span class="query-label">Searching for</span>
                        <span class="query-text">"<?php echo $query; ?>"</span>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="search-header centered">
                <div class="hero-badge">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                    <span>Find Your Manga</span>
                </div>
                <h1 class="search-title">Search Manga</h1>
                <p class="search-description">Discover thousands of manga titles - from classic masterpieces to latest releases</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="container">
    <?php if ($query): ?>
        <?php
        $searchResults = fetchFromAPI('manga?q=' . urlencode($query) . '&limit=20');
        $resultCount = isset($searchResults['data']) ? count($searchResults['data']) : 0;
        ?>
        
        <?php if ($searchResults && isset($searchResults['data']) && !empty($searchResults['data'])): ?>
            <div class="results-info">
                <div class="results-stats">
                    <div class="stat-badge">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                        </svg>
                        <span class="results-count">
                            <strong><?php echo $resultCount; ?></strong> 
                            <?php echo $resultCount === 1 ? 'manga found' : 'manga found'; ?>
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="manga-grid">
                <?php foreach ($searchResults['data'] as $manga): ?>
                    <a href="<?php echo BASE_URL . 'manga/' . $manga['mal_id']; ?>" class="manga-card">
                        <div class="manga-image-wrapper">
                            <img src="<?php echo $manga['images']['jpg']['image_url']; ?>" 
                                 alt="<?php echo clean($manga['title']); ?>"
                                 class="manga-image"
                                 loading="lazy">
                            <div class="manga-overlay">
                                <div class="overlay-content">
                                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <path d="M12 8v8M8 12h8"></path>
                                    </svg>
                                    <span class="view-text">View Details</span>
                                </div>
                            </div>
                            <?php if (isset($manga['score']) && $manga['score']): ?>
                                <div class="score-badge">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                    <span><?php echo $manga['score']; ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="manga-card-body">
                            <h3 class="manga-title"><?php echo clean($manga['title']); ?></h3>
                            <div class="manga-meta">
                                <span class="meta-item">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                                    </svg>
                                    <?php echo $manga['type'] ?? 'Unknown'; ?>
                                </span>
                                <?php if (isset($manga['chapters']) && $manga['chapters']): ?>
                                    <span class="meta-divider">•</span>
                                    <span class="meta-item">
                                        <?php echo $manga['chapters']; ?> Ch
                                    </span>
                                <?php endif; ?>
                            </div>
                            <?php if (isset($manga['status'])): ?>
                                <div class="manga-status">
                                    <span class="status-badge status-<?php echo strtolower(str_replace(' ', '-', $manga['status'])); ?>">
                                        <span class="status-dot"></span>
                                        <?php echo $manga['status']; ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                        <line x1="11" y1="8" x2="11" y2="14"></line>
                        <line x1="8" y1="11" x2="14" y2="11"></line>
                    </svg>
                </div>
                <h2 class="empty-title">No Results Found</h2>
                <p class="empty-description">
                    We couldn't find any manga matching <strong>"<?php echo $query; ?>"</strong>
                </p>
                <div class="empty-suggestions">
                    <h3 class="suggestions-title">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                            <line x1="12" y1="17" x2="12.01" y2="17"></line>
                        </svg>
                        Try these suggestions:
                    </h3>
                    <ul class="suggestions-list">
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            Check your spelling
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            Use different or more general keywords
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            Try searching for the author's name
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            Browse our top manga instead
                        </li>
                    </ul>
                </div>
                <div class="empty-actions">
                    <a href="<?php echo BASE_URL; ?>top" class="btn-primary">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                        Browse Top Manga
                    </a>
                    <a href="<?php echo BASE_URL; ?>" class="btn-secondary">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        </svg>
                        Back to Home
                    </a>
                </div>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="empty-state welcome-state">
            <div class="empty-icon">
                <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.35-4.35"></path>
                </svg>
            </div>
            <h2 class="empty-title">Start Your Search</h2>
            <p class="empty-description">Enter a manga title, author, or keyword to discover amazing stories</p>
            
            <form class="inline-search-form" action="<?php echo BASE_URL; ?>search" method="GET">
                <div class="search-wrapper">
                    <svg class="search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                    <input type="text" name="q" class="search-input" placeholder="Search for manga..." required autofocus>
                    <button type="submit" class="search-button">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                        Search
                    </button>
                </div>
            </form>
            
            <div class="search-examples">
                <p class="examples-title">Popular searches:</p>
                <div class="examples-tags">
                    <a href="<?php echo BASE_URL; ?>search?q=One+Piece" class="example-tag">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                        One Piece
                    </a>
                    <a href="<?php echo BASE_URL; ?>search?q=Naruto" class="example-tag">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                        Naruto
                    </a>
                    <a href="<?php echo BASE_URL; ?>search?q=Berserk" class="example-tag">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                        Berserk
                    </a>
                    <a href="<?php echo BASE_URL; ?>search?q=Attack+on+Titan" class="example-tag">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                        Attack on Titan
                    </a>
                    <a href="<?php echo BASE_URL; ?>search?q=Demon+Slayer" class="example-tag">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                        Demon Slayer
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
:root {
    --color-bg: #ffffff;
    --color-fg: #000000;
    --color-border: #e0e0e0;
    --color-hover: #f5f5f5;
    --color-text-secondary: #666666;
    --color-text-tertiary: #999999;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

/* ==== Hero Section ==== */
.search-results-hero {
    border-bottom: 2px solid var(--color-fg);
    padding: 80px 0 50px;
    margin-bottom: 48px;
    position: relative;
}

.search-results-hero::before {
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

.search-header {
    max-width: 900px;
}

.search-header.centered {
    text-align: center;
    max-width: 700px;
    margin: 0 auto;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    background: var(--color-fg);
    color: var(--color-bg);
    border-radius: 50px;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    margin-bottom: 20px;
}

.search-breadcrumb {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
    font-size: 14px;
}

.breadcrumb-link {
    display: flex;
    align-items: center;
    gap: 6px;
    color: var(--color-text-secondary);
    text-decoration: none;
    font-weight: 600;
    transition: all 0.2s ease;
    padding: 6px 10px;
    border-radius: 6px;
}

.breadcrumb-link:hover {
    color: var(--color-fg);
    background: var(--color-hover);
}

.search-breadcrumb > svg {
    color: var(--color-text-tertiary);
    flex-shrink: 0;
}

.breadcrumb-current {
    color: var(--color-fg);
    font-weight: 700;
}

.search-title {
    font-size: 48px;
    font-weight: 900;
    letter-spacing: -1px;
    line-height: 1.1;
    margin: 0 0 20px 0;
    color: var(--color-fg);
}

.search-description {
    font-size: 18px;
    line-height: 1.7;
    color: var(--color-text-secondary);
    margin: 0;
}

.search-query-display {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 20px 24px;
    background: var(--color-hover);
    border: 2px solid var(--color-border);
    border-radius: 12px;
    margin-top: 24px;
}

.search-query-display svg {
    flex-shrink: 0;
    color: var(--color-fg);
}

.query-info {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.query-label {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--color-text-tertiary);
}

.query-text {
    font-size: 20px;
    font-weight: 800;
    color: var(--color-fg);
}

/* ==== Results Info ==== */
.results-info {
    margin-bottom: 32px;
}

.results-stats {
    display: flex;
    align-items: center;
    gap: 16px;
}

.stat-badge {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 20px;
    background: var(--color-fg);
    color: var(--color-bg);
    border-radius: 50px;
    font-size: 14px;
    font-weight: 600;
}

.results-count strong {
    font-weight: 900;
    font-size: 16px;
}

/* ==== Manga Grid ==== */
.manga-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 24px;
    margin-bottom: 80px;
}

.manga-card {
    display: flex;
    flex-direction: column;
    text-decoration: none;
    color: inherit;
    background: var(--color-bg);
    border: 2px solid var(--color-border);
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.manga-card:hover {
    border-color: var(--color-fg);
    transform: translateY(-8px);
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.15);
}

.manga-image-wrapper {
    position: relative;
    width: 100%;
    aspect-ratio: 3 / 4;
    overflow: hidden;
    background: var(--color-hover);
}

.manga-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: all 0.4s ease;
    
}



.manga-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.85);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.manga-card:hover .manga-overlay {
    opacity: 1;
}

.overlay-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    color: white;
}

.view-text {
    font-size: 14px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.score-badge {
    position: absolute;
    top: 12px;
    right: 12px;
    display: flex;
    align-items: center;
    gap: 4px;
    padding: 6px 10px;
    background: var(--color-fg);
    color: var(--color-bg);
    border-radius: 50px;
    font-size: 13px;
    font-weight: 800;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
}

.manga-card-body {
    padding: 16px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    flex: 1;
}

.manga-title {
    font-size: 16px;
    font-weight: 800;
    line-height: 1.3;
    margin: 0;
    color: var(--color-fg);
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.manga-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    color: var(--color-text-secondary);
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 4px;
    font-weight: 600;
}

.meta-divider {
    color: var(--color-text-tertiary);
}

.manga-status {
    margin-top: auto;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    background: var(--color-hover);
    border: 1px solid var(--color-border);
    border-radius: 50px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--color-text-tertiary);
}

.status-badge.status-finished .status-dot,
.status-badge.status-completed .status-dot {
    background: var(--color-fg);
}

.status-badge.status-publishing .status-dot {
    background: var(--color-text-secondary);
    animation: pulse 2s infinite;
}

/* ==== Empty State ==== */
.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 80px 20px;
    max-width: 700px;
    margin: 0 auto;
}

.empty-state.welcome-state {
    padding: 60px 20px 100px;
}

.empty-icon {
    margin-bottom: 28px;
    color: var(--color-text-tertiary);
}

.empty-title {
    font-size: 32px;
    font-weight: 900;
    margin: 0 0 16px 0;
    color: var(--color-fg);
    letter-spacing: -0.5px;
}

.empty-description {
    font-size: 17px;
    line-height: 1.7;
    color: var(--color-text-secondary);
    margin: 0 0 40px 0;
}

.empty-description strong {
    color: var(--color-fg);
    font-weight: 800;
}

.empty-suggestions {
    width: 100%;
    padding: 28px;
    background: var(--color-hover);
    border: 2px solid var(--color-border);
    border-radius: 12px;
    margin-bottom: 32px;
    text-align: left;
}

.suggestions-title {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 16px;
    font-weight: 800;
    color: var(--color-fg);
    margin: 0 0 16px 0;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.suggestions-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.suggestions-list li {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    color: var(--color-text-secondary);
    font-weight: 600;
    padding: 10px 12px;
    background: var(--color-bg);
    border-radius: 8px;
}

.suggestions-list li svg {
    flex-shrink: 0;
    color: var(--color-fg);
}

.empty-actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    justify-content: center;
}

.btn-primary,
.btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 14px 24px;
    text-decoration: none;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 700;
    transition: all 0.3s ease;
    border: 2px solid;
}

.btn-primary {
    background: var(--color-fg);
    color: var(--color-bg);
    border-color: var(--color-fg);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
}

.btn-secondary {
    background: var(--color-bg);
    color: var(--color-fg);
    border-color: var(--color-border);
}

.btn-secondary:hover {
    border-color: var(--color-fg);
    background: var(--color-hover);
}

/* ==== Inline Search Form ==== */
.inline-search-form {
    width: 100%;
    max-width: 600px;
    margin-bottom: 40px;
}

.inline-search-form .search-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.inline-search-form .search-icon {
    position: absolute;
    left: 20px;
    color: var(--color-text-tertiary);
    pointer-events: none;
}

.inline-search-form .search-input {
    width: 100%;
    height: 56px;
    padding: 0 140px 0 52px;
    font-size: 16px;
    font-family: 'Inter', sans-serif;
    font-weight: 600;
    color: var(--color-fg);
    background: var(--color-bg);
    border: 2px solid var(--color-border);
    border-radius: 12px;
    outline: none;
    transition: all 0.3s ease;
}

.inline-search-form .search-input::placeholder {
    color: var(--color-text-tertiary);
    font-weight: 500;
}

.inline-search-form .search-input:focus {
    border-color: var(--color-fg);
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
}

.inline-search-form .search-button {
    position: absolute;
    right: 8px;
    height: 40px;
    padding: 0 20px;
    display: flex;
    align-items: center;
    gap: 8px;
    background: var(--color-fg);
    color: var(--color-bg);
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 700;
    font-family: 'Inter', sans-serif;
    cursor: pointer;
    transition: all 0.3s ease;
}

.inline-search-form .search-button:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

/* ==== Search Examples ==== */
.search-examples {
    width: 100%;
    text-align: center;
}

.examples-title {
    font-size: 13px;
    color: var(--color-text-secondary);
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin: 0 0 16px 0;
}

.examples-tags {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 10px;
}

.example-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 16px;
    background: var(--color-bg);
    border: 2px solid var(--color-border);
    border-radius: 50px;
    font-size: 13px;
    font-weight: 700;
    color: var(--color-text-secondary);
    text-decoration: none;
    transition: all 0.3s ease;
}

.example-tag:hover {
    border-color: var(--color-fg);
    background: var(--color-fg);
    color: var(--color-bg);
    transform: translateY(-2px);
}

/* ==== Responsive ==== */
@media (max-width: 968px) {
    .search-results-hero {
        padding: 60px 0 40px;
        margin-bottom: 40px;
    }
    
    .search-title {
        font-size: 36px;
    }
    
    .search-description {
        font-size: 16px;
    }
    
    .manga-grid {
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 20px;
    }
}

@media (max-width: 640px) {
    .search-results-hero {
        padding: 50px 0 30px;
        margin-bottom: 32px;
    }
    
    .search-title {
        font-size: 28px;
    }
    
    .search-description {
        font-size: 15px;
    }
    
    .search-query-display {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
        padding: 16px 20px;
    }
    
    .query-text {
        font-size: 18px;
    }
    
    .stat-badge {
        padding: 10px 16px;
        font-size: 13px;
    }
    
    .manga-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }
    
    .manga-card-body {
        padding: 12px;
    }
    
    .manga-title {
        font-size: 14px;
    }
    
    .empty-state {
        padding: 60px 20px;
    }
    
    .empty-state.welcome-state {
        padding: 40px 20px 80px;
    }
    
    .empty-icon svg {
        width: 64px;
        height: 64px;
    }
    
    .empty-title {
        font-size: 26px;
    }
    
    .empty-description {
        font-size: 15px;
    }
    
    .empty-suggestions {
        padding: 20px;
    }
    
    .suggestions-title {
        font-size: 14px;
    }
    
    .suggestions-list li {
        font-size: 13px;
        padding: 8px 10px;
    }
    
    .empty-actions {
        flex-direction: column;
        width: 100%;
    }
    
    .btn-primary,
    .btn-secondary {
        width: 100%;
        justify-content: center;
        padding: 12px 20px;
    }
    
    .inline-search-form .search-input {
        height: 52px;
        padding: 0 120px 0 48px;
        font-size: 15px;
    }
    
    .inline-search-form .search-icon {
        left: 16px;
    }
    
    .inline-search-form .search-button {
        padding: 0 16px;
        font-size: 13px;
        gap: 6px;
    }
    
    .inline-search-form .search-button svg {
        width: 14px;
        height: 14px;
    }
    
    .examples-tags {
        gap: 8px;
    }
    
    .example-tag {
        padding: 8px 14px;
        font-size: 12px;
    }
    
    .example-tag svg {
        width: 12px;
        height: 12px;
    }
}

@media (max-width: 400px) {
    .manga-grid {
        grid-template-columns: 1fr;
    }
}
</style>
<div class="hero-section">
    <div class="container-home">
        <div class="hero-content">
            <h1 class="hero-title">Discover Popular Manga</h1>
            <p class="hero-description">Explore trending manga series with detailed information and ratings</p>
        </div>
    </div>
</div>

<div class="container-home">
    <?php
    // Ambil hingga 50 data (otomatis sudah difilter 18+)
    $popularManga = fetchFromAPI('manga?order_by=popularity&sort=desc', 2, 25);
    ?>

    <?php if ($popularManga && isset($popularManga['data']) && count($popularManga['data']) > 0): ?>
        <div class="manga-grid">
            <?php foreach ($popularManga['data'] as $manga): ?>
                <a href="<?php echo BASE_URL . 'manga/' . $manga['mal_id']; ?>" class="manga-card">
                    <div class="manga-image-wrapper">
                        <img src="<?php echo $manga['images']['jpg']['image_url']; ?>" 
                             alt="<?php echo clean($manga['title']); ?>"
                             class="manga-image">
                        <div class="manga-overlay">
                            <span class="view-details">View Details →</span>
                        </div>
                    </div>
                    <div class="manga-card-body">
                        <h3 class="manga-title"><?php echo clean($manga['title']); ?></h3>
                        <div class="manga-meta">
                            <span class="manga-score">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                                <?php echo $manga['score'] ?? 'N/A'; ?>
                            </span>
                            <span class="manga-type"><?php echo $manga['type'] ?? 'Unknown'; ?></span>
                        </div>
                        <?php if (isset($manga['status'])): ?>
                            <div class="manga-status">
                                <span class="status-badge <?php echo strtolower(str_replace(' ', '-', $manga['status'])); ?>">
                                    <?php echo $manga['status']; ?>
                                </span>
                            </div>
                        <?php endif; ?>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="error-state">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <h3>Unable to Load Data</h3>
            <p>Please try refreshing the page</p>
        </div>
    <?php endif; ?>
</div>


<style>
:root {
    --color-background: #ffffff;
    --color-feg: #000000;
    --color-borde: #e5e5e5;
    --color-hoverr: #f5f5f5;
    --color-text-secondari: #666666;
    --color-text-tertiari: #999999;
}

.hero-section {
    border-bottom: 1px solid var(--color-borde);
    padding: 80px 0 60px;
    margin-bottom: 60px;
}

.hero-content {
    max-width: 700px;
}

.hero-title {
    font-size: 48px;
    font-weight: 700;
    letter-spacing: -0.03em;
    line-height: 1.1;
    margin: 0 0 16px 0;
    color: var(--color-feg);
}

.hero-description {
    font-size: 20px;
    line-height: 1.6;
    color: var(--color-text-secondari);
    margin: 0;
}

.container-home {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
}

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
    border: 1px solid var(--color-borde);
    border-radius: 8px;
    overflow: hidden;
    transition: all 0.2s ease;
    background: var(--color-background);
}

.manga-card:hover {
    border-color: var(--color-feg);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.manga-image-wrapper {
    position: relative;
    aspect-ratio: 3/4;
    overflow: hidden;
    background: var(--color-hoverr);
}

.manga-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.manga-card:hover .manga-image {
    transform: scale(1.05);
}

.manga-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
    padding: 20px 16px 16px;
    opacity: 0;
    transition: opacity 0.2s ease;
}

.manga-card:hover .manga-overlay {
    opacity: 1;
}

.view-details {
    color: #ffffff;
    font-size: 14px;
    font-weight: 500;
}

.manga-card-body {
    padding: 16px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    flex: 1;
}

.manga-title {
    font-size: 15px;
    font-weight: 600;
    line-height: 1.4;
    margin: 0;
    color: var(--color-feg);
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.manga-meta {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 13px;
    color: var(--color-text-secondari);
}

.manga-score {
    display: flex;
    align-items: center;
    gap: 4px;
    font-weight: 500;
    color: var(--color-feg);
}

.manga-score svg {
    color: var(--color-feg);
}

.manga-type {
    padding: 2px 8px;
    background: var(--color-hoverr);
    border-radius: 4px;
    font-size: 12px;
    font-weight: 500;
}

.manga-status {
    margin-top: auto;
    padding-top: 8px;
}

.status-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    border: 1px solid var(--color-borde);
}

.status-badge.finished {
    background: var(--color-feg);
    color: var(--color-background);
    border-color: var(--color-feg);
}

.status-badge.ongoing {
    background: var(--color-background);
    color: var(--color-feg);
}

.error-state {
    text-align: center;
    padding: 80px 20px;
    color: var(--color-text-secondari);
}

.error-state svg {
    margin-bottom: 16px;
    color: var(--color-text-tertiari);
}

.error-state h3 {
    font-size: 18px;
    font-weight: 600;
    margin: 0 0 8px 0;
    color: var(--color-feg);
}

.error-state p {
    margin: 0;
    font-size: 14px;
}

@media (max-width: 768px) {
    .hero-section {
        padding: 60px 0 40px;
        margin-bottom: 40px;
    }
    
    .hero-title {
        font-size: 36px;
    }
    
    .hero-description {
        font-size: 18px;
    }
    
    .manga-grid {
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 16px;
    }
}
</style>
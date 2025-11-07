<div class="top-manga-hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-badge">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                <span>Rated by Community</span>
            </div>
            <h1 class="hero-title">Top Rated Manga</h1>
            <p class="hero-description">Discover the highest rated manga of all time, ranked by community scores</p>
            <div class="hero-stats">
                <div class="hero-stat-item">
                    <span class="stat-number">20</span>
                    <span class="stat-text">Top Titles</span>
                </div>
                <div class="hero-stat-divider"></div>
                <div class="hero-stat-item">
                    <span class="stat-number">∞</span>
                    <span class="stat-text">Stories</span>
                </div>
                <div class="hero-stat-divider"></div>
                <div class="hero-stat-item">
                    <span class="stat-number">★</span>
                    <span class="stat-text">Highest Rated</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <?php
    $topManga = fetchFromAPI('top/manga?limit=20');
    ?>
    
    <?php if ($topManga && isset($topManga['data'])): ?>
        <div class="filter-bar">
            <div class="filter-info">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="M12 16v-4M12 8h.01"></path>
                </svg>
                <span>Showing top <?php echo count($topManga['data']); ?> manga based on user ratings</span>
            </div>
        </div>

        <div class="top-manga-list">
            <?php foreach ($topManga['data'] as $index => $manga): ?>
                <a href="<?php echo BASE_URL . 'manga/' . $manga['mal_id']; ?>" class="top-manga-item">
                    <div class="rank-badge">
                        <?php if ($manga['rank'] <= 3): ?>
                            <div class="trophy-icon">
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/>
                                </svg>
                            </div>
                        <?php endif; ?>
                        <span class="rank-number">#<?php echo $manga['rank']; ?></span>
                    </div>
                    
                    <div class="manga-thumbnail">
                        <img src="<?php echo $manga['images']['jpg']['image_url']; ?>" 
                             alt="<?php echo clean($manga['title']); ?>"
                             class="manga-image"
                             loading="lazy">
                        <div class="image-overlay">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M12 8v8M8 12h8"></path>
                            </svg>
                        </div>
                    </div>
                    
                    <div class="manga-content">
                        <div class="manga-header">
                            <h3 class="manga-title"><?php echo clean($manga['title']); ?></h3>
                            <?php if (isset($manga['title_english']) && $manga['title_english']): ?>
                                <p class="manga-subtitle"><?php echo clean($manga['title_english']); ?></p>
                            <?php endif; ?>
                        </div>
                        
                        <div class="manga-stats">
                            <div class="stat-badge featured">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                                <span class="stat-value"><?php echo $manga['score'] ?? 'N/A'; ?></span>
                                <span class="stat-suffix">/ 10</span>
                            </div>
                            
                            <?php if (isset($manga['scored_by']) && $manga['scored_by']): ?>
                                <div class="stat-item">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                    <span class="stat-value"><?php echo number_format($manga['scored_by']); ?></span>
                                    <span class="stat-label">voters</span>
                                </div>
                            <?php endif; ?>
                            
                            <div class="stat-item">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                                </svg>
                                <span class="stat-label">Type:</span>
                                <span class="stat-value"><?php echo $manga['type']; ?></span>
                            </div>
                            
                            <div class="stat-item">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                </svg>
                                <span class="stat-label">Volumes:</span>
                                <span class="stat-value"><?php echo $manga['volumes'] ?? '?'; ?></span>
                            </div>
                            
                            <div class="stat-item status-badge">
                                <span class="status-dot status-<?php echo strtolower($manga['status']); ?>"></span>
                                <span class="stat-value"><?php echo $manga['status']; ?></span>
                            </div>
                        </div>
                        
                        <?php if (!empty($manga['genres'])): ?>
                            <div class="manga-genres">
                                <?php 
                                $displayGenres = array_slice($manga['genres'], 0, 4);
                                foreach ($displayGenres as $genre): 
                                ?>
                                    <span class="genre-tag"><?php echo clean($genre['name']); ?></span>
                                <?php endforeach; ?>
                                <?php if (count($manga['genres']) > 4): ?>
                                    <span class="genre-tag more">+<?php echo count($manga['genres']) - 4; ?> more</span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($manga['synopsis']) && $manga['synopsis']): ?>
                            <p class="manga-synopsis">
                                <?php echo clean(substr($manga['synopsis'], 0, 150)) . '...'; ?>
                            </p>
                        <?php endif; ?>
                    </div>
                    
                    <div class="manga-arrow">
                        <span class="view-details">View Details</span>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="error-state">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <h3>Unable to Load Data</h3>
            <p>We couldn't fetch the manga list. Please try refreshing the page.</p>
            <button onclick="location.reload()" class="retry-button">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21.5 2v6h-6M2.5 22v-6h6M2 11.5a10 10 0 0 1 18.8-4.3M22 12.5a10 10 0 0 1-18.8 4.2"/>
                </svg>
                Retry
            </button>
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
    --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.08);
    --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.12);
    --shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.16);
}

.top-manga-hero {
    border-bottom: 2px solid var(--color-fg);
    padding: 80px 0 60px;
    margin-bottom: 40px;
    position: relative;
}

.top-manga-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, 
        var(--color-fg) 0%, 
        var(--color-fg) 33%, 
        transparent 33%, 
        transparent 66%, 
        var(--color-fg) 66%, 
        var(--color-fg) 100%
    );
}

.hero-content {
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
    font-weight: 600;
    margin-bottom: 20px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}

.hero-stats {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 32px;
    margin-top: 32px;
    padding: 24px;
    background: var(--color-hover);
    border: 1px solid var(--color-border);
    border-radius: 12px;
}

.hero-stat-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
}

.hero-stat-item .stat-number {
    font-size: 32px;
    font-weight: 800;
    color: var(--color-fg);
    line-height: 1;
}

.hero-stat-item .stat-text {
    font-size: 12px;
    color: var(--color-text-secondary);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.hero-stat-divider {
    width: 1px;
    height: 40px;
    background: var(--color-border);
}

.filter-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 20px;
    background: var(--color-hover);
    border: 1px solid var(--color-border);
    border-radius: 8px;
    margin-bottom: 24px;
}

.filter-info {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    color: var(--color-text-secondary);
}

.top-manga-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
    margin-bottom: 80px;
}

.top-manga-item {
    display: grid;
    grid-template-columns: 80px 140px 1fr auto;
    gap: 28px;
    align-items: center;
    padding: 24px 28px;
    background: var(--color-bg);
    border: 2px solid var(--color-border);
    border-radius: 12px;
    text-decoration: none;
    color: inherit;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.top-manga-item::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: var(--color-fg);
    transform: scaleY(0);
    transition: transform 0.3s ease;
}

.top-manga-item:hover::before {
    transform: scaleY(1);
}

.top-manga-item:hover {
    border-color: var(--color-fg);
    box-shadow: var(--shadow-lg);
    transform: translateX(8px);
}

.rank-badge {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 4px;
    min-width: 80px;
    position: relative;
}

.trophy-icon {
    position: absolute;
    top: -8px;
    opacity: 0.15;
}

.rank-number {
    font-size: 32px;
    font-weight: 900;
    color: var(--color-fg);
    font-variant-numeric: tabular-nums;
    position: relative;
    z-index: 1;
}

.top-manga-item:nth-child(1) .rank-number {
    color: #000000;
}

.top-manga-item:nth-child(1) .trophy-icon {
    opacity: 1;
    color: #FFD700;
}

.top-manga-item:nth-child(2) .trophy-icon {
    opacity: 1;
    color: #C0C0C0;
}

.top-manga-item:nth-child(3) .trophy-icon {
    opacity: 1;
    color: #CD7F32;
}

.manga-thumbnail {
    width: 140px;
    height: 200px;
    border-radius: 8px;
    overflow: hidden;
    border: 2px solid var(--color-border);
    flex-shrink: 0;
    position: relative;
    box-shadow: var(--shadow-sm);
}

.image-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.8);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
    color: white;
}

.top-manga-item:hover .image-overlay {
    opacity: 1;
}

.manga-thumbnail .manga-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    filter: grayscale(100%);
}

.top-manga-item:hover .manga-image {
    transform: scale(1.1);
    filter: grayscale(0%);
}

.manga-content {
    display: flex;
    flex-direction: column;
    gap: 16px;
    flex: 1;
    min-width: 0;
}

.manga-header {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.manga-content .manga-title {
    font-size: 20px;
    font-weight: 800;
    line-height: 1.3;
    margin: 0;
    color: var(--color-fg);
    letter-spacing: -0.5px;
}

.manga-subtitle {
    font-size: 14px;
    color: var(--color-text-secondary);
    margin: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    font-style: italic;
}

.manga-synopsis {
    font-size: 13px;
    line-height: 1.6;
    color: var(--color-text-secondary);
    margin: 0;
    border-left: 3px solid var(--color-border);
    padding-left: 12px;
}

.manga-stats {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
}

.stat-badge.featured {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    background: var(--color-fg);
    color: var(--color-bg);
    border-radius: 8px;
    font-weight: 800;
    font-size: 15px;
    box-shadow: var(--shadow-sm);
}

.stat-suffix {
    font-size: 11px;
    opacity: 0.7;
    font-weight: 600;
}

.stat-badge svg {
    flex-shrink: 0;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    background: var(--color-hover);
    border: 1px solid var(--color-border);
    border-radius: 6px;
    font-size: 12px;
}

.stat-item svg {
    flex-shrink: 0;
    color: var(--color-text-tertiary);
}

.stat-item .stat-label {
    color: var(--color-text-tertiary);
    font-weight: 500;
}

.stat-item .stat-value {
    font-weight: 700;
    color: var(--color-fg);
}

.status-badge {
    gap: 8px;
}

.status-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--color-text-tertiary);
    flex-shrink: 0;
}

.status-dot.status-finished,
.status-dot.status-completed {
    background: #000000;
}

.status-dot.status-publishing {
    background: #666666;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

.manga-genres {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.genre-tag {
    padding: 5px 12px;
    background: var(--color-bg);
    border: 1.5px solid var(--color-border);
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    color: var(--color-text-secondary);
    transition: all 0.2s ease;
}

.genre-tag:hover {
    border-color: var(--color-fg);
    color: var(--color-fg);
}

.genre-tag.more {
    background: var(--color-fg);
    color: var(--color-bg);
    border-color: var(--color-fg);
}

.manga-arrow {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 8px;
    color: var(--color-text-tertiary);
    transition: all 0.3s ease;
}

.view-details {
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    opacity: 0;
    transform: translateY(4px);
    transition: all 0.3s ease;
}

.top-manga-item:hover .manga-arrow {
    color: var(--color-fg);
    transform: translateX(4px);
}

.top-manga-item:hover .view-details {
    opacity: 1;
    transform: translateY(0);
}

.error-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 80px 20px;
    text-align: center;
    gap: 16px;
}

.error-state svg {
    color: var(--color-text-tertiary);
}

.error-state h3 {
    font-size: 24px;
    font-weight: 700;
    margin: 0;
    color: var(--color-fg);
}

.error-state p {
    font-size: 14px;
    color: var(--color-text-secondary);
    margin: 0;
}

.retry-button {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: var(--color-fg);
    color: var(--color-bg);
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    margin-top: 12px;
    transition: all 0.2s ease;
}

.retry-button:hover {
    box-shadow: var(--shadow-md);
    transform: translateY(-2px);
}

@media (max-width: 968px) {
    .top-manga-item {
        grid-template-columns: 60px 120px 1fr;
        gap: 20px;
    }
    
    .manga-arrow {
        display: none;
    }
    
    .manga-thumbnail {
        width: 120px;
        height: 170px;
    }
    
    .manga-content .manga-title {
        font-size: 18px;
    }
    
    .manga-stats {
        gap: 12px;
    }

    .hero-stats {
        gap: 20px;
    }

    .hero-stat-item .stat-number {
        font-size: 24px;
    }
}

@media (max-width: 640px) {
    .top-manga-hero {
        padding: 60px 0 40px;
        margin-bottom: 30px;
    }

    .hero-stats {
        gap: 16px;
        padding: 20px 16px;
    }

    .hero-stat-item .stat-number {
        font-size: 20px;
    }

    .hero-stat-item .stat-text {
        font-size: 10px;
    }

    .hero-stat-divider {
        height: 30px;
    }
    
    .filter-bar {
        padding: 12px 16px;
    }

    .filter-info {
        font-size: 12px;
    }

    .top-manga-item {
        grid-template-columns: 50px 90px 1fr;
        gap: 16px;
        padding: 16px;
    }
    
    .rank-badge {
        min-width: 50px;
    }
    
    .rank-number {
        font-size: 24px;
    }

    .trophy-icon {
        display: none;
    }
    
    .manga-thumbnail {
        width: 90px;
        height: 130px;
    }
    
    .manga-content .manga-title {
        font-size: 16px;
    }
    
    .manga-subtitle {
        font-size: 13px;
    }

    .manga-synopsis {
        display: none;
    }
    
    .stat-badge.featured {
        padding: 6px 10px;
        font-size: 13px;
    }
    
    .stat-item:not(.status-badge) {
        display: none;
    }
    
    .genre-tag {
        font-size: 11px;
        padding: 4px 10px;
    }
}
</style>
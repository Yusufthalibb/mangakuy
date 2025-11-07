<div class="detail-hero">
    <div class="container">
        <?php
        if (isset($mangaId)) {
            $mangaData = fetchFromAPI('manga/' . $mangaId);
            if ($mangaData && isset($mangaData['data'])) {
                $manga = $mangaData['data'];
        ?>
                <div class="detail-back">
                    <a href="<?php echo BASE_URL; ?>" class="back-link">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M19 12H5M12 19l-7-7 7-7"/>
                        </svg>
                        <span>Back to Home</span>
                    </a>
                </div>

                <div class="detail-container">
                    <!-- Left Sidebar -->
                    <div class="detail-sidebar">
                        <div class="cover-wrapper">
                            <img src="<?php echo $manga['images']['jpg']['large_image_url']; ?>" 
                                 alt="<?php echo clean($manga['title']); ?>"
                                 class="cover-image">
                            <div class="cover-overlay">
                                
                                    <span><?php echo $manga['score'] ?? 'N/A'; ?></span>
                                
                            </div>
                        </div>
                        
                        <!-- Quick Stats -->
                        <div class="quick-stats">
                            <div class="stat-card featured">
                                <div class="stat-icon">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                </div>
                                <div class="stat-content">
                                    <div class="stat-value"><?php echo $manga['score'] ?? 'N/A'; ?></div>
                                    <div class="stat-label">Score</div>
                                    <div class="stat-sub"><?php echo number_format($manga['scored_by']); ?> users</div>
                                </div>
                            </div>

                            <div class="stat-card">
                                <div class="stat-icon">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                </div>
                                <div class="stat-content">
                                    <div class="stat-value"><?php echo number_format($manga['members']); ?></div>
                                    <div class="stat-label">Members</div>
                                </div>
                            </div>

                            <div class="stat-card">
                                <div class="stat-icon">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                    </svg>
                                </div>
                                <div class="stat-content">
                                    <div class="stat-value"><?php echo number_format($manga['favorites']); ?></div>
                                    <div class="stat-label">Favorites</div>
                                </div>
                            </div>
                        </div>

                        <!-- Rankings -->
                        <div class="ranking-box">
                            <h3 class="ranking-title">Rankings</h3>
                            <div class="ranking-item">
                                <span class="ranking-label">Ranked</span>
                                <span class="ranking-value">#<?php echo number_format($manga['rank']); ?></span>
                            </div>
                            <div class="ranking-item">
                                <span class="ranking-label">Popularity</span>
                                <span class="ranking-value">#<?php echo number_format($manga['popularity']); ?></span>
                            </div>
                        </div>

                        <!-- External Links -->
                        <?php if (!empty($manga['external'])): ?>
                        <div class="external-links">
                            <h3 class="external-title">External Links</h3>
                            <?php foreach (array_slice($manga['external'], 0, 3) as $link): ?>
                                <a href="<?php echo $link['url']; ?>" target="_blank" class="external-link">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                        <polyline points="15 3 21 3 21 9"></polyline>
                                        <line x1="10" y1="14" x2="21" y2="3"></line>
                                    </svg>
                                    <?php echo clean($link['name']); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Main Content -->
                    <div class="detail-content">
                        <!-- Header -->
                        <div class="content-header">
                            <div class="title-section">
                                <h1 class="manga-title"><?php echo clean($manga['title']); ?></h1>
                                <?php if (isset($manga['title_english']) && $manga['title_english']): ?>
                                    <p class="manga-subtitle"><?php echo clean($manga['title_english']); ?></p>
                                <?php endif; ?>
                                <?php if (isset($manga['title_japanese']) && $manga['title_japanese']): ?>
                                    <p class="manga-japanese"><?php echo clean($manga['title_japanese']); ?></p>
                                <?php endif; ?>
                            </div>

                            <!-- Meta Badges -->
                            <div class="meta-badges">
                                <span class="status-badge status-<?php echo strtolower(str_replace(' ', '-', $manga['status'])); ?>">
                                    <span class="status-dot"></span>
                                    <?php echo $manga['status']; ?>
                                </span>
                                <span class="type-badge"><?php echo $manga['type']; ?></span>
                            </div>
                        </div>

                        <!-- Info Grid -->
                        <div class="info-grid-main">
                            <div class="info-card">
                                <div class="info-icon">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                                    </svg>
                                </div>
                                <div class="info-text">
                                    <div class="info-label">Type</div>
                                    <div class="info-value"><?php echo $manga['type']; ?></div>
                                </div>
                            </div>

                            <div class="info-card">
                                <div class="info-icon">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                    </svg>
                                </div>
                                <div class="info-text">
                                    <div class="info-label">Volumes</div>
                                    <div class="info-value"><?php echo $manga['volumes'] ?? '?'; ?></div>
                                </div>
                            </div>

                            <div class="info-card">
                                <div class="info-icon">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14 2 14 8 20 8"></polyline>
                                        <line x1="16" y1="13" x2="8" y2="13"></line>
                                        <line x1="16" y1="17" x2="8" y2="17"></line>
                                        <polyline points="10 9 9 9 8 9"></polyline>
                                    </svg>
                                </div>
                                <div class="info-text">
                                    <div class="info-label">Chapters</div>
                                    <div class="info-value"><?php echo $manga['chapters'] ?? '?'; ?></div>
                                </div>
                            </div>

                            <div class="info-card">
                                <div class="info-icon">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                </div>
                                <div class="info-text">
                                    <div class="info-label">Published</div>
                                    <div class="info-value-small">
                                        <?php 
                                        if (isset($manga['published']['from'])) {
                                            echo date('M Y', strtotime($manga['published']['from']));
                                            if (isset($manga['published']['to']) && $manga['published']['to']) {
                                                echo ' - ' . date('M Y', strtotime($manga['published']['to']));
                                            } else {
                                                echo ' - ?';
                                            }
                                        } else {
                                            echo 'Unknown';
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Genres & Themes -->
                        <?php if (!empty($manga['genres']) || !empty($manga['themes']) || !empty($manga['demographics'])): ?>
                            <div class="content-section">
                                <h2 class="section-heading">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="3" width="7" height="7"></rect>
                                        <rect x="14" y="3" width="7" height="7"></rect>
                                        <rect x="14" y="14" width="7" height="7"></rect>
                                        <rect x="3" y="14" width="7" height="7"></rect>
                                    </svg>
                                    Genres, Themes & Demographics
                                </h2>
                                <div class="genre-tags">
                                    <?php 
                                    $allTags = array_merge(
                                        $manga['genres'] ?? [], 
                                        $manga['themes'] ?? [],
                                        $manga['demographics'] ?? []
                                    );
                                    foreach ($allTags as $tag): 
                                    ?>
                                        <span class="genre-tag"><?php echo clean($tag['name']); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Synopsis -->
                        <div class="content-section">
                            <h2 class="section-heading">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="16" y1="13" x2="8" y2="13"></line>
                                    <line x1="16" y1="17" x2="8" y2="17"></line>
                                    <line x1="10" y1="9" x2="8" y2="9"></line>
                                </svg>
                                Synopsis
                            </h2>
                            <div class="synopsis">
                                <?php echo nl2br(clean($manga['synopsis'] ?? 'No synopsis available.')); ?>
                            </div>
                        </div>

                        <!-- Authors -->
                        <?php if (!empty($manga['authors'])): ?>
                            <div class="content-section">
                                <h2 class="section-heading">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                    Authors & Artists
                                </h2>
                                <div class="authors-grid">
                                    <?php foreach ($manga['authors'] as $author): ?>
                                        <div class="author-card">
                                            <div class="author-avatar">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                                    <circle cx="12" cy="7" r="4"></circle>
                                                </svg>
                                            </div>
                                            <div class="author-info">
                                                <span class="author-name"><?php echo clean($author['name']); ?></span>
                                                <span class="author-role"><?php echo clean($author['type']); ?></span>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Statistics -->
                        <div class="content-section">
                            <h2 class="section-heading">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="18" y1="20" x2="18" y2="10"></line>
                                    <line x1="12" y1="20" x2="12" y2="4"></line>
                                    <line x1="6" y1="20" x2="6" y2="14"></line>
                                </svg>
                                Statistics
                            </h2>
                            <div class="stats-grid">
                                <div class="stat-box">
                                    <div class="stat-box-label">Score</div>
                                    <div class="stat-box-value"><?php echo $manga['score'] ?? 'N/A'; ?></div>
                                    <div class="stat-box-sub"><?php echo number_format($manga['scored_by']); ?> users</div>
                                </div>
                                <div class="stat-box">
                                    <div class="stat-box-label">Ranked</div>
                                    <div class="stat-box-value">#<?php echo number_format($manga['rank']); ?></div>
                                    <div class="stat-box-sub">Overall</div>
                                </div>
                                <div class="stat-box">
                                    <div class="stat-box-label">Popularity</div>
                                    <div class="stat-box-value">#<?php echo number_format($manga['popularity']); ?></div>
                                    <div class="stat-box-sub">Most Popular</div>
                                </div>
                                <div class="stat-box">
                                    <div class="stat-box-label">Members</div>
                                    <div class="stat-box-value"><?php echo number_format($manga['members']); ?></div>
                                    <div class="stat-box-sub">Reading</div>
                                </div>
                                <div class="stat-box">
                                    <div class="stat-box-label">Favorites</div>
                                    <div class="stat-box-value"><?php echo number_format($manga['favorites']); ?></div>
                                    <div class="stat-box-sub">Users</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        <?php
            } else {
                echo '<div class="error-message">
                        <div class="error-icon">
                            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                        </div>
                        <h2>Manga Not Found</h2>
                        <p>The manga you are looking for does not exist or has been removed.</p>
                        <a href="' . BASE_URL . '" class="error-button">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M19 12H5M12 19l-7-7 7-7"/>
                            </svg>
                            Return Home
                        </a>
                      </div>';
            }
        }
        ?>
    </div>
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

body {
    background-color: #fafafa;
    color: #222;
    font-family: 'Inter', sans-serif;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 40px 20px;
}

/* ==== Back Button ==== */
.detail-back {
    margin-bottom: 30px;
}

.back-link {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    color: var(--color-text-secondary);
    font-weight: 600;
    font-size: 15px;
    padding: 10px 20px;
    border: 2px solid var(--color-border);
    border-radius: 8px;
    transition: all 0.3s ease;
}

.back-link:hover {
    color: var(--color-fg);
    border-color: var(--color-fg);
    transform: translateX(-4px);
}

/* ==== Layout ==== */
.detail-container {
    display: grid;
    grid-template-columns: 320px 1fr;
    gap: 40px;
}

/* ==== Sidebar ==== */
.detail-sidebar {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.cover-wrapper {
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    border: 2px solid var(--color-border);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
}

.cover-image {
    width: 100%;
    display: block;
    transition: transform 0.4s ease;
   
}


.cover-overlay {
    position: absolute;
    top: 16px;
    right: 16px;
}

.overlay-badge {
    display: flex;
    align-items: center;
    gap: 6px;
    background: var(--color-fg);
    color: var(--color-bg);
    padding: 8px 14px;
    border-radius: 50px;
    font-weight: 800;
    font-size: 16px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3);
}

/* ==== Quick Stats ==== */
.quick-stats {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px;
    background: var(--color-bg);
    border: 2px solid var(--color-border);
    border-radius: 10px;
    transition: all 0.3s ease;
}

.stat-card:hover {
    border-color: var(--color-fg);
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
}

.stat-card.featured {
    background: var(--color-fg);
    color: var(--color-bg);
    border-color: var(--color-fg);
}

.stat-icon {
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--color-hover);
    border-radius: 8px;
    flex-shrink: 0;
}

.info-text {
    flex: 1;
}

.info-label {
    font-size: 11px;
    color: var(--color-text-tertiary);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 4px;
}

.info-value {
    font-size: 18px;
    font-weight: 800;
    color: var(--color-fg);
}

.info-value-small {
    font-size: 14px;
    font-weight: 700;
    color: var(--color-fg);
}

/* ==== Content Sections ==== */
.content-section {
    background: var(--color-bg);
    border: 2px solid var(--color-border);
    border-radius: 12px;
    padding: 28px;
}

.section-heading {
    font-size: 20px;
    font-weight: 800;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* ==== Genre Tags ==== */
.genre-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.genre-tag {
    padding: 8px 16px;
    background: var(--color-bg);
    border: 2px solid var(--color-border);
    border-radius: 50px;
    font-size: 13px;
    font-weight: 700;
    color: var(--color-text-secondary);
    transition: all 0.3s ease;
    cursor: pointer;
}

.genre-tag:hover {
    background: var(--color-fg);
    color: var(--color-bg);
    border-color: var(--color-fg);
    transform: translateY(-2px);
}

/* ==== Synopsis ==== */
.synopsis {
    line-height: 1.9;
    color: var(--color-text-secondary);
    font-size: 15px;
    text-align: justify;
    padding: 20px;
    background: var(--color-hover);
    border-radius: 8px;
    border-left: 4px solid var(--color-fg);
}

/* ==== Authors Grid ==== */
.authors-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 16px;
}

.author-card {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 16px;
    background: var(--color-hover);
    border: 2px solid var(--color-border);
    border-radius: 10px;
    transition: all 0.3s ease;
}

.author-card:hover {
    border-color: var(--color-fg);
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
}

.author-avatar {
    width: 48px;
    height: 48px;
    background: var(--color-fg);
    color: var(--color-bg);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.author-info {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.author-name {
    font-weight: 700;
    font-size: 14px;
    color: var(--color-fg);
}

.author-role {
    font-size: 12px;
    color: var(--color-text-tertiary);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
}

/* ==== Statistics Grid ==== */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 16px;
}

.stat-box {
    text-align: center;
    padding: 20px;
    background: var(--color-hover);
    border: 2px solid var(--color-border);
    border-radius: 10px;
    transition: all 0.3s ease;
}

.stat-box:hover {
    border-color: var(--color-fg);
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
}

.stat-box-label {
    font-size: 11px;
    color: var(--color-text-tertiary);
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 8px;
}

.stat-box-value {
    font-size: 28px;
    font-weight: 900;
    color: var(--color-fg);
    margin-bottom: 4px;
}

.stat-box-sub {
    font-size: 11px;
    color: var(--color-text-secondary);
    font-weight: 600;
}

/* ==== Error Message ==== */
.error-message {
    text-align: center;
    padding: 80px 40px;
    background: var(--color-bg);
    border: 2px solid var(--color-border);
    border-radius: 16px;
    max-width: 600px;
    margin: 40px auto;
}

.error-icon {
    margin-bottom: 24px;
}

.error-icon svg {
    color: var(--color-text-tertiary);
}

.error-message h2 {
    font-size: 32px;
    font-weight: 900;
    margin: 0 0 16px 0;
    color: var(--color-fg);
}

.error-message p {
    font-size: 16px;
    color: var(--color-text-secondary);
    margin: 0 0 32px 0;
}

.error-button {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 14px 28px;
    background: var(--color-fg);
    color: var(--color-bg);
    text-decoration: none;
    border-radius: 8px;
    font-weight: 700;
    font-size: 15px;
    transition: all 0.3s ease;
    border: 2px solid var(--color-fg);
}

.error-button:hover {
    background: var(--color-bg);
    color: var(--color-fg);
    transform: translateY(-2px);
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
}

/* ==== Responsive ==== */
@media (max-width: 968px) {
    .detail-container {
        grid-template-columns: 1fr;
    }

    .detail-sidebar {
        max-width: 400px;
        margin: 0 auto;
    }

    .info-grid-main {
        grid-template-columns: repeat(2, 1fr);
    }

    .stats-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 640px) {
    .container {
        padding: 20px 16px;
    }

    .manga-title {
        font-size: 28px;
    }

    .manga-subtitle {
        font-size: 16px;
    }

    .info-grid-main {
        grid-template-columns: 1fr;
    }

    .authors-grid {
        grid-template-columns: 1fr;
    }

    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .content-section {
        padding: 20px;
    }

    .section-heading {
        font-size: 18px;
    }

    .synopsis {
        font-size: 14px;
        padding: 16px;
    }
}

.stat-card.featured .stat-icon {
    background: rgba(255, 255, 255, 0.2);
}

.stat-content {
    flex: 1;
}

.stat-value {
    font-size: 24px;
    font-weight: 900;
    line-height: 1;
    margin-bottom: 4px;
}

.stat-label {
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    opacity: 0.7;
}

.stat-sub {
    font-size: 11px;
    opacity: 0.6;
    margin-top: 2px;
}

/* ==== Rankings ==== */
.ranking-box {
    background: var(--color-bg);
    border: 2px solid var(--color-border);
    border-radius: 10px;
    padding: 20px;
}

.ranking-title {
    font-size: 16px;
    font-weight: 800;
    margin-bottom: 16px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.ranking-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid var(--color-border);
}

.ranking-item:last-child {
    border-bottom: none;
}

.ranking-label {
    font-size: 14px;
    color: var(--color-text-secondary);
    font-weight: 600;
}

.ranking-value {
    font-size: 18px;
    font-weight: 900;
}

/* ==== External Links ==== */
.external-links {
    background: var(--color-bg);
    border: 2px solid var(--color-border);
    border-radius: 10px;
    padding: 20px;
}

.external-title {
    font-size: 16px;
    font-weight: 800;
    margin-bottom: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.external-link {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    margin-bottom: 6px;
    text-decoration: none;
    color: var(--color-text-secondary);
    font-size: 13px;
    font-weight: 600;
    border: 1px solid var(--color-border);
    border-radius: 6px;
    transition: all 0.3s ease;
}

.external-link:hover {
    background: var(--color-fg);
    color: var(--color-bg);
    border-color: var(--color-fg);
}

/* ==== Main Content ==== */
.detail-content {
    display: flex;
    flex-direction: column;
    gap: 32px;
}

.content-header {
    padding-bottom: 24px;
    border-bottom: 3px solid var(--color-fg);
}

.title-section {
    margin-bottom: 20px;
}

.manga-title {
    font-size: 36px;
    font-weight: 900;
    margin: 0 0 8px 0;
    line-height: 1.2;
    letter-spacing: -1px;
}

.manga-subtitle {
    font-size: 18px;
    color: var(--color-text-secondary);
    margin: 0 0 4px 0;
    font-style: italic;
}

.manga-japanese {
    font-size: 16px;
    color: var(--color-text-tertiary);
    margin: 0;
}

.meta-badges {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.status-badge,
.type-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    border: 2px solid var(--color-border);
    border-radius: 50px;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-badge {
    background: var(--color-fg);
    color: var(--color-bg);
    border-color: var(--color-fg);
}

.status-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--color-bg);
}

.status-publishing .status-dot {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

/* ==== Info Grid ==== */
.info-grid-main {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
}

.info-card {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 20px;
    background: var(--color-bg);
    border: 2px solid var(--color-border);
    border-radius: 10px;
    transition: all 0.3s ease;
}

.info-card:hover {
    border-color: var(--color-fg);
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
}

.info-icon {
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>
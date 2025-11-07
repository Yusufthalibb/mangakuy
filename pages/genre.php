<div class="container">
    <?php
    // Ambil ID genre dari URL, misal: /genre/1
    $genreId = isset($params[0]) ? intval($params[0]) : 0;
    $genreName = 'Tidak Diketahui';

    if ($genreId > 0) {
        // Cari nama genre berdasarkan ID untuk ditampilkan di judul
        $allGenresData = fetchFromAPI('genres/manga');
        if ($allGenresData && isset($allGenresData['data'])) {
            foreach ($allGenresData['data'] as $genre) {
                if ($genre['mal_id'] == $genreId) {
                    $genreName = $genre['name'];
                    break;
                }
            }
        }

        // Ambil data manga berdasarkan ID genre
        $genreManga = fetchFromAPI('manga?genres=' . $genreId . '&order_by=popularity&sort=desc&limit=20');
    ?>
        <h1>Manga Genre: <?php echo clean($genreName); ?></h1>
        <p>Menampilkan manga populer dengan genre <strong><?php echo clean($genreName); ?></strong>.</p>
        
        <div class="manga-grid">
            <?php if ($genreManga && isset($genreManga['data']) && !empty($genreManga['data'])): ?>
                <?php foreach ($genreManga['data'] as $manga): ?>
                    <a href="<?php echo BASE_URL . 'manga/' . $manga['mal_id']; ?>" class="manga-card">
                        <img src="<?php echo $manga['images']['jpg']['image_url']; ?>" alt="<?php echo clean($manga['title']); ?>">
                        <div class="manga-card-body">
                            <h3 class="manga-title"><?php echo clean($manga['title']); ?></h3>
                            <p class="manga-info">⭐ <?php echo $manga['score']; ?> | <?php echo $manga['type']; ?></p>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Tidak ada manga yang ditemukan untuk genre ini.</p>
            <?php endif; ?>
        </div>
    <?php
    } else {
        echo '<h1>ID Genre tidak valid.</h1>';
    }
    ?>
</div>
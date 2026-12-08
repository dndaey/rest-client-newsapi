
<?php
require_once 'config/config.php';

// Mengambil data berita dari NewsAPI
$news = getTechnologyNews();

$articles = [];
$error = '';

if (isset($news['status']) && $news['status'] === 'ok') {
    $articles = $news['articles'] ?? [];
} else {
    $error = $news['message'] ?? 'Gagal mengambil berita.';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Technology News - REST Client</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            Technology News
        </a>
        <span class="text-white">REST Client PHP</span>
    </div>
</nav>

<div class="container py-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold">Berita Teknologi</h1>
        <p class="text-muted">
            Informasi berita teknologi dari Amerika Serikat
            menggunakan NewsAPI.
        </p>
    </div>

    <?php if ($error !== ''): ?>

        <div class="alert alert-danger">
            Gagal mengambil berita: <?= htmlspecialchars($error) ?>
        </div>

    <?php elseif (empty($articles)): ?>

        <div class="alert alert-warning">
            Belum ada berita yang tersedia.
        </div>

    <?php else: ?>

        <div class="row g-4">

            <?php foreach ($articles as $article): ?>

                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">

                        <?php if (!empty($article['urlToImage'])): ?>
                            <img
                                src="<?= htmlspecialchars($article['urlToImage']) ?>"
                                class="card-img-top news-image"
                                alt="Gambar berita">
                        <?php endif; ?>

                        <div class="card-body d-flex flex-column">

                            <h5 class="card-title">
                                <?= htmlspecialchars($article['title'] ?? 'Tanpa Judul') ?>
                            </h5>

                            <p class="card-text text-muted">
                                <?= htmlspecialchars(
                                    $article['description'] ?? 'Tidak ada deskripsi.'
                                ) ?>
                            </p>

                            <a
                                href="<?= htmlspecialchars($article['url'] ?? '#') ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-primary mt-auto">
                                Baca Selengkapnya
                            </a>

                        </div>
                    </div>
                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>

<footer class="bg-dark text-white text-center py-3">
    REST Client NewsAPI | Pengujian Perangkat Lunak
</footer>

</body>
</html>
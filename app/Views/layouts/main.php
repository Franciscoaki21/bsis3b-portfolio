<?php $nav = ['' => 'Home', 'about' => 'About us', 'projects' => 'Projects', 'school' => 'Our school', 'developers' => 'Developers', 'contact' => 'Contact']; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Portfolio') ?> | <?= esc(config('Site')->team) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link href="<?= base_url('css/site.css') ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg site-nav sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url() ?>"><?= esc(config('Site')->team) ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
        <div id="menu" class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <?php foreach ($nav as $path => $label): ?>
                    <li class="nav-item"><a class="nav-link <?= uri_string() === $path ? 'active' : '' ?>" href="<?= base_url($path) ?>"><?= $label ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</nav>

<main><?= $this->renderSection('content') ?></main>

<footer class="site-footer">
    <div class="container"><?= esc(config('Site')->team) ?> &middot; <?= esc(config('Site')->section) ?>, <?= esc(config('Site')->school) ?>2026</div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

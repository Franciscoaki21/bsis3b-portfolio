<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="section">
    <div class="container">
        <h2 class="section-title">Projects</h2>
        <div class="row g-4">
            <?php foreach ($projects as $p): ?>
                <div class="col-md-6 col-lg-4">
                    <article class="card-pop h-100">
                        <p class="kicker"><?= esc($p->getType()) ?></p>
                        <h3><?= esc($p->getTitle()) ?></h3>
                        <p><?= esc($p->getText()) ?></p>
                        <?php foreach ($p->getTech() as $t): ?><span class="chip"><?= esc($t) ?></span><?php endforeach; ?>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

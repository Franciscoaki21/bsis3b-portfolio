<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<header class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <p class="tag"><?= esc(config('Site')->program) ?> &middot; <?= esc(config('Site')->school) ?></p>
                <h1>Two sweet couple developers. <span class="mark">One portfolio.</span></h1>
                <p class="lead">We design and build web systems with CodeIgniter 4, MySQL and Bootstrap. Take a look at who we are and what we have made.</p>
                <a href="<?= base_url('projects') ?>" class="btn btn-coral btn-lg me-2">See our projects</a>
                <a href="<?= base_url('contact') ?>" class="btn btn-ghost btn-lg">Say hello</a>
            </div>
            <div class="col-lg-5">
                <div class="duo">
                    <?php foreach ($members as $i => $m): ?>
                        <figure class="duo-item duo-<?= $i + 1 ?>">
                            <img src="<?= base_url($m->getPhoto()) ?>" alt="Photo of <?= esc($m->getName()) ?>">
                            <figcaption><?= esc($m->getName()) ?></figcaption>
                        </figure>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</header>

<section class="section">
    <div class="container">
        <h2 class="section-title">Featured projects</h2>
        <div class="row g-4">
            <?php foreach ($projects as $p): ?>
                <div class="col-md-4">
                    <article class="card-pop h-100">
                        <p class="kicker"><?= esc($p->getType()) ?></p>
                        <h3><?= esc($p->getTitle()) ?></h3>
                        <p><?= esc($p->getText()) ?></p>
                        <?php foreach ($p->getTech() as $t): ?><span class="chip"><?= esc($t) ?></span><?php endforeach; ?>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="mt-4"><a class="link-strong" href="<?= base_url('projects') ?>">All projects &rarr;</a></p>
    </div>
</section>
<?= $this->endSection() ?>

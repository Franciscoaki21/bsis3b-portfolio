<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="section">
    <div class="container">
        <h2 class="section-title">About us</h2>
        <div class="row g-4">
            <?php foreach ($members as $i => $m): ?>
                <div class="col-md-6">
                    <article class="card-pop member member-<?= $i + 1 ?> h-100">
                        <img src="<?= base_url($m->getPhoto()) ?>" alt="Photo of <?= esc($m->getName()) ?>" class="member-photo">
                        <div>
                            <h3><?= esc($m->getName()) ?></h3>
                            <p class="kicker"><?= esc($m->getRole()) ?></p>
                            <p><?= esc($m->getBio()) ?></p>
                            <div class="mb-3"><?php foreach ($m->getSkills() as $s): ?><span class="chip"><?= esc($s) ?></span><?php endforeach; ?></div>
                            <a class="link-strong" href="<?= esc($m->getGithub()) ?>">GitHub profile &rarr;</a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

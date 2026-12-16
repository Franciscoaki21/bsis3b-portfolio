<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="section">
    <div class="container">
        <h2 class="section-title">Our school: <?= esc($site->school) ?></h2>
        <div class="row g-4">
            <div class="col-md-6"><article class="card-pop h-100"><p class="kicker">Vision</p><p class="fs-5 fw-bold">&ldquo;<?= esc($site->vision) ?>&rdquo;</p></article></div>
            <div class="col-md-6"><article class="card-pop h-100"><p class="kicker">Philosophy</p><p class="fs-5 fw-bold">&ldquo;<?= esc($site->philosophy) ?>&rdquo;</p><p class="kicker mt-4">Core values</p><p class="mb-0 fw-bold"><?= esc($site->coreValues) ?></p></article></div>
            <div class="col-12">
                <article class="card-pop">
                    <p class="kicker">Mission</p>
                    <p><?= esc($site->missionIntro) ?></p>
                    <ol type="A" class="mb-0">
                        <?php foreach ($site->mission as $item): ?><li class="mb-2"><?= esc($item) ?></li><?php endforeach; ?>
                    </ol>
                </article>
            </div>
        </div>
        <p class="mt-4 small">Source: <a class="link-strong" href="<?= esc($site->vmpSource) ?>">CCC official website, VMP page</a></p>
    </div>
</section>
<?= $this->endSection() ?>

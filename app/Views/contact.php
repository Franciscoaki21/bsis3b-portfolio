<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="section">
    <div class="container">
        <div class="row justify-content-center"><div class="col-lg-7">
            <h2 class="section-title">Contact us</h2>
            <?php if (session()->getFlashdata('sent')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('sent')) ?></div><?php endif; ?>
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger"><?php foreach (session()->getFlashdata('errors') as $e): ?><div><?= esc($e) ?></div><?php endforeach; ?></div>
            <?php endif; ?>
            <form action="<?= base_url('contact') ?>" method="post" class="card-pop">
                <?= csrf_field() ?>
                <div class="mb-3"><label class="form-label" for="name">Your name</label><input class="form-control" id="name" name="name" value="<?= esc(old('name')) ?>" required></div>
                <div class="mb-3"><label class="form-label" for="email">Your email</label><input type="email" class="form-control" id="email" name="email" value="<?= esc(old('email')) ?>" required></div>
                <div class="mb-3"><label class="form-label" for="message">Message</label><textarea class="form-control" id="message" name="message" rows="4" required><?= esc(old('message')) ?></textarea></div>
                <button class="btn btn-coral btn-lg">Send message</button>
            </form>
        </div></div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="section">
    <div class="container">
        <h2 class="section-title">Developer info</h2>
        <p class="lead">Group <?= esc($site->team) ?> &middot; <?= esc($site->program) ?>, <?= esc($site->section) ?> &middot; <?= esc($site->subject) ?></p>
        <div class="table-responsive card-pop p-0 my-4">
            <table class="table align-middle mb-0">
                <thead><tr><th>Member</th><th>Role</th><th>Module</th><th>GitHub</th></tr></thead>
                <tbody>
                <?php foreach ($members as $m): ?>
                    <tr>
                        <td><?= esc($m->getName()) ?></td>
                        <td><?= esc($m->getRole()) ?></td>
                        <td><?= esc($m->getModule()) ?></td>
                        <td><a href="<?= esc($m->getGithub()) ?>">Profile</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <h3 class="h5">Built with</h3>
        <span class="chip">CodeIgniter 4</span><span class="chip">PHP 8.2</span><span class="chip">Bootstrap 5</span><span class="chip">Git and GitHub</span>
    </div>
</section>
<?= $this->endSection() ?>

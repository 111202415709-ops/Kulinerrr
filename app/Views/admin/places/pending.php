<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2 class="mb-4"><i class="bi bi-hourglass-split"></i> Tempat Pending</h2>

<?php if (empty($places)): ?>
    <div class="alert alert-info">Tidak ada tempat pending.</div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($places as $p): ?>
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="badge bg-warning text-dark mb-1">Pending</span>
                                <h5 class="mb-1"><?= esc($p['name']) ?></h5>
                                <small class="text-muted"><?= esc($p['category_name']) ?> · oleh <?= esc($p['contributor_name']) ?></small>
                            </div>
                        </div>
                        <p class="small text-muted mt-2 mb-2"><i class="bi bi-geo-alt"></i> <?= esc($p['address']) ?></p>
                        <p class="small"><?= esc(mb_strimwidth($p['description'] ?? '', 0, 200, '...')) ?></p>
                        <div class="d-flex gap-2">
                            <form action="/admin/approve/<?= $p['id'] ?>" method="POST" class="d-inline">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-success"><i class="bi bi-check-lg"></i> Approve</button>
                            </form>
                            <form action="/admin/reject/<?= $p['id'] ?>" method="POST" class="d-inline">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-danger"><i class="bi bi-x-lg"></i> Reject</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>

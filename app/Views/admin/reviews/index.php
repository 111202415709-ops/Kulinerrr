<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>

<div class="mb-4">
    <h2 class="fw-bold">Moderasi Review</h2>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3">Reviewer</th>
                        <th class="py-3">Tempat</th>
                        <th class="py-3">Rating</th>
                        <th class="py-3" style="width: 40%;">Komentar</th>
                        <th class="px-4 py-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pendingReviews)): ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">Semua ulasan sudah dimoderasi.</td></tr>
                    <?php else: ?>
                        <?php foreach ($pendingReviews as $r): ?>
                            <tr>
                                <td class="px-4 fw-bold text-dark"><?= esc($r['reviewer_name']) ?></td>
                                <td><span class="badge bg-light text-primary border"><?= esc($r['place_name']) ?></span></td>
                                <td><span class="text-warning fw-bold">⭐ <?= $r['rating'] ?></span></td>
                                <td class="small text-muted"><?= esc($r['review_text']) ?></td>
                                <td class="px-4 text-end">
                                    <div class="btn-group">
                                        <form action="/admin/reviews/approve/<?= $r['id'] ?>" method="POST" class="d-inline">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-success text-white px-3">Approve</button>
                                        </form>
                                        <form action="/admin/reviews/delete/<?= $r['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus review?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger border-0 ms-2"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>

<div class="page-header mb-4">
    <h2 class="fw-bold">Moderasi Review</h2>
    <p class="text-muted">Pantau dan hapus ulasan pengguna yang tidak pantas.</p>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted small text-uppercase">
                    <tr>
                        <th class="px-4 py-3">Waktu</th>
                        <th class="py-3">Reviewer</th>
                        <th class="py-3">Tempat Kuliner</th>
                        <th class="py-3">Rating</th>
                        <th class="py-3" style="width: 35%;">Komentar</th>
                        <th class="px-4 py-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php if (empty($reviews)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Belum ada review yang masuk.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($reviews as $r): ?>
                            <tr>
                                <td class="px-4 small text-muted">
                                    <?= date('d/m/y', strtotime($r['created_at'])) ?><br>
                                    <?= date('H:i', strtotime($r['created_at'])) ?>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= esc($r['reviewer_name']) ?></div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-primary border"><?= esc($r['place_name']) ?></span>
                                </td>
                                <td>
                                    <span class="text-warning fw-bold">⭐ <?= $r['rating'] ?></span>
                                </td>
                                <td class="small text-muted">
                                    <?= esc($r['review_text']) ?>
                                </td>
                                <td class="px-4 text-end">
                                    <form action="/admin/reviews/delete/<?= $r['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus review ini secara permanen?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger border-0">
                                            <i class="bi bi-trash me-1"></i> Hapus
                                        </button>
                                    </form>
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

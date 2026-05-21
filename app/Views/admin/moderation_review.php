<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-chat-left-text me-2 text-primary"></i>Daftar Semua Ulasan</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3">Tempat Kuliner</th>
                                <th>Reviewer</th>
                                <th>Komentar</th>
                                <th class="text-center">Rating</th>
                                <th class="px-4 text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($reviews)): ?>
                                <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada ulasan pengguna.</td></tr>
                            <?php else: ?>
                                <?php foreach ($reviews as $r): ?>
                                    <tr>
                                        <td class="px-4 fw-bold"><?= esc($r['place_name']) ?></td>
                                        <td><span class="badge bg-light text-dark border"><i class="bi bi-person me-1"></i><?= esc($r['reviewer_name']) ?></span></td>
                                        <td class="small text-muted" style="max-width: 300px;"><?= esc($r['review_text']) ?></td>
                                        <td class="text-center"><span class="text-warning fw-bold">⭐ <?= $r['rating'] ?></span></td>
                                        <td class="px-4 text-end">
                                            <a href="<?= base_url('admin/reviews/delete/' . $r['id']) ?>" 
                                               class="btn btn-sm btn-outline-danger border-0" 
                                               onclick="return confirm('Yakin ingin menghapus review ini secara permanen?')">
                                                <i class="bi bi-trash"></i> Hapus
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

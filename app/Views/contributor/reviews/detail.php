<?= $this->extend('layout/main_layout') ?>

<?= $this->section('content') ?>

<div class="breadcrumb-custom">
    <a href="/dashboard">Dashboard</a> <span class="separator">/</span> <a href="/contributor/reviews">Pantau Ulasan</a> <span class="separator">/</span> Detail
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="page-title"><?= esc($place['name']) ?></h2>
        <p class="text-muted mb-0">Total <?= count($reviews) ?> ulasan dari pengunjung.</p>
    </div>
    <a href="/contributor/reviews" class="btn btn-outline-secondary btn-sm rounded-pill px-3 shadow-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Toko
    </a>
</div>

<div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 20px;">
    <div class="card-body p-0">
        <?php if (empty($reviews)): ?>
            <div class="text-center py-5">
                <i class="bi bi-chat-square-text display-4 text-muted opacity-25"></i>
                <p class="text-muted mt-3">Belum ada pengunjung yang memberikan ulasan untuk tempat ini.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="px-4 py-3">Pengunjung</th>
                            <th class="py-3">Rating</th>
                            <th class="py-3" style="width: 50%;">Komentar</th>
                            <th class="px-4 py-3 text-end">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        <?php foreach ($reviews as $r): ?>
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; font-size: 0.8rem; font-weight: bold;">
                                            <?= strtoupper(substr($r['visitor_name'], 0, 1)) ?>
                                        </div>
                                        <span class="fw-bold small text-dark"><?= esc($r['visitor_name']) ?></span>
                                    </div>
                                </td>
                                <td class="py-3">
                                    <span class="text-warning fw-bold small">⭐ <?= $r['rating'] ?></span>
                                </td>
                                <td class="py-3">
                                    <p class="small text-muted mb-0" style="font-style: italic;">"<?= esc($r['review_text']) ?>"</p>
                                </td>
                                <td class="px-4 py-3 text-end small text-muted">
                                    <?= date('d M Y', strtotime($r['created_at'])) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>

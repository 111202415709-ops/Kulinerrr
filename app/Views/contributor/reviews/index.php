<?= $this->extend('layout/main_layout') ?>

<?= $this->section('content') ?>

<div class="breadcrumb-custom">
    <a href="/dashboard">Dashboard</a> <span class="separator">/</span> Pantau Ulasan
</div>

<div class="page-title mb-4">
    <h2 class="fw-bold">Ulasan Pengunjung</h2>
    <p class="text-muted">Pilih toko Anda untuk melihat apa yang dikatakan pengunjung.</p>
</div>

<div class="row g-4">
    <?php if (empty($places)): ?>
        <div class="col-12 text-center py-5">
            <div class="card border-0 shadow-sm py-5" style="border-radius: 20px;">
                <i class="bi bi-shop display-1 text-muted opacity-25"></i>
                <h4 class="mt-3 fw-bold">Belum Ada Toko</h4>
                <p class="text-muted">Daftarkan tempat kuliner Anda terlebih dahulu untuk menerima ulasan.</p>
                <a href="/submit-place" class="btn btn-primary rounded-pill px-4 mx-auto mt-2">Daftarkan Tempat</a>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($places as $p): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 15px; transition: transform 0.2s;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="fw-bold text-dark mb-0"><?= esc($p['name']) ?></h5>
                            <span class="badge bg-primary bg-opacity-10 text-primary border-0 rounded-pill px-3">
                                ⭐ <?= number_format($p['average_rating'], 1) ?>
                            </span>
                        </div>
                        <p class="text-muted small mb-4"><i class="bi bi-geo-alt me-1"></i><?= esc(mb_strimwidth($p['address'], 0, 60, '...')) ?></p>
                        
                        <div class="d-grid">
                            <a href="/contributor/reviews/detail/<?= $p['id'] ?>" class="btn btn-outline-primary rounded-pill fw-bold">
                                <i class="bi bi-chat-left-text me-2"></i>Lihat Ulasan Pengunjung
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<style>
    .card:hover { transform: translateY(-5px); }
</style>

<?= $this->endSection() ?>

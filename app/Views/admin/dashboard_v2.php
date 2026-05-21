<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2>Panel Administrasi</h2>
        <p class="text-muted">Statistik sistem dan moderasi konten.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-primary text-white">
            <div class="card-body text-center">
                <h6 class="text-uppercase small">Total Tempat</h6>
                <h2 class="display-6 fw-bold"><?= $totalPlaces ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-info text-white">
            <div class="card-body text-center">
                <h6 class="text-uppercase small">User Aktif</h6>
                <h2 class="display-6 fw-bold"><?= $activeUsers ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-warning text-dark">
            <div class="card-body text-center">
                <h6 class="text-uppercase small">Pending Moderasi</h6>
                <h2 class="display-6 fw-bold"><?= $pendingPlaces ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 bg-danger text-white">
            <div class="card-body text-center">
                <h6 class="text-uppercase small">Pending Review</h6>
                <h2 class="display-6 fw-bold"><?= $pendingReviews ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Tempat Kuliner Terbaru</h5>
                <a href="/admin/places" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama</th>
                                <th>Kontributor</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentPlaces as $place): ?>
                                <tr>
                                    <td><?= esc($place['name']) ?></td>
                                    <td><?= esc($place['username']) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $place['status'] === 'approved' ? 'success' : 'warning' ?>">
                                            <?= esc($place['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($place['status'] === 'pending'): ?>
                                            <a href="/admin/moderation" class="btn btn-sm btn-primary">Moderasi</a>
                                        <?php else: ?>
                                            <a href="/detail/<?= $place['slug'] ?>" target="_blank" class="btn btn-sm btn-light border">Cek</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Manajemen Cepat</h5>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <a href="/admin/categories" class="list-group-item list-group-item-action py-3">
                        <i class="bi bi-tag me-2"></i> Kelola Kategori
                    </a>
                    <a href="/admin/tags" class="list-group-item list-group-item-action py-3">
                        <i class="bi bi-hash me-2"></i> Kelola Tags
                    </a>
                    <a href="/admin/moderation" class="list-group-item list-group-item-action py-3">
                        <i class="bi bi-shield-check me-2"></i> Antrian Moderasi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

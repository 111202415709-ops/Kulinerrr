<?= $this->extend('layout/main_layout') ?>

<?= $this->section('content') ?>

<div class="breadcrumb-custom">
    <a href="/contributor/dashboard">Dashboard</a> <span class="separator">/</span> Review Saya
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="page-title"><i class="bi bi-star me-2 text-warning"></i>Riwayat Review Saya</h2>
</div>

<div class="row g-4">
    <?php if (empty($myReviews)): ?>
        <div class="col-12">
            <div class="card border-0 shadow-sm text-center py-5" style="border-radius: 15px;">
                <div class="card-body">
                    <i class="bi bi-chat-square-text display-1 text-muted opacity-25"></i>
                    <h4 class="mt-3 fw-bold">Belum Ada Review</h4>
                    <p class="text-muted">Ulasan yang Anda tulis akan muncul di sini.</p>
                    <a href="/browse" class="btn btn-primary rounded-pill px-4">Cari Tempat Kuliner</a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($myReviews as $r): ?>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h6 class="fw-bold mb-1"><?= esc($r['place_name']) ?></h6>
                                <span class="badge bg-light text-primary border-0 rounded-pill small"><?= esc($r['category_name']) ?></span>
                            </div>
                            <div class="text-warning fw-bold">
                                ⭐ <?= $r['rating'] ?>
                            </div>
                        </div>
                        <p class="text-muted small mb-3" style="font-style: italic;">"<?= esc($r['review_text']) ?>"</p>
                        <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top">
                            <small class="text-muted"><i class="bi bi-calendar-event me-1"></i><?= date('d M Y', strtotime($r['created_at'])) ?></small>
                            
                            <?php 
                                $createdAt = strtotime($r['created_at']);
                                $canEdit = (time() - $createdAt) < 86400; // 24 jam
                            ?>
                            
                            <?php if($canEdit): ?>
                                <a href="/reviews/edit/<?= $r['id'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">Edit Review</a>
                            <?php else: ?>
                                <span class="text-muted small"><i class="bi bi-lock-fill me-1"></i>Terkunci</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

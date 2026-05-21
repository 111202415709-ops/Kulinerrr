<?= $this->extend('layout/user_layout') ?>

<?= $this->section('content') ?>

<style>
    /* Hero Banner Full Width */
    .hero-view {
        position: relative;
        height: 550px;
        background: #111827;
        margin-bottom: 3rem;
    }
    .hero-view img { width: 100%; height: 100%; object-fit: cover; opacity: 0.65; }
    .hero-view-overlay {
        position: absolute;
        bottom: 0; left: 0; right: 0;
        padding: 4rem 0;
        background: linear-gradient(to top, #f8fafc, transparent);
    }
    
    .btn-back-float {
        position: absolute;
        top: 2rem; left: 2rem;
        z-index: 100;
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        color: white;
        border: 1px solid rgba(255,255,255,0.2);
        padding: 0.6rem 1.2rem;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-back-float:hover { background: white; color: #1e3a8a; }

    /* horizontal Info Bar */
    .info-strip {
        display: flex;
        gap: 3rem;
        align-items: center;
        padding: 1.5rem 0;
        border-bottom: 1px solid #e2e8f0;
        margin-bottom: 3rem;
    }
    .info-strip-item { display: flex; align-items: center; gap: 10px; font-weight: 600; color: #4b5563; }
    .info-strip-item i { color: #4f46e5; font-size: 1.2rem; }

    .section-card { background: white; border-radius: 20px; padding: 2.5rem; margin-bottom: 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.02); }
    .gallery-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; }
    .gallery-grid img { width: 100%; height: 220px; object-fit: cover; border-radius: 15px; }

    /* Star Rating */
    .star-rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: 5px;
    }
    .star-rating input { display: none; }
    .star-rating label {
        font-size: 2rem;
        color: #e2e8f0;
        cursor: pointer;
        transition: 0.2s;
    }
    .star-rating input:checked ~ label,
    .star-rating label:hover,
    .star-rating label:hover ~ label {
        color: #fbbf24;
    }

    .btn-navy {
        background-color: #0f172a;
        color: white;
        padding: 0.8rem 2.5rem;
        border-radius: 12px;
        font-weight: 600;
        transition: 0.3s;
        border: none;
    }
    .btn-navy:hover {
        background-color: #1e293b;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
    }

    .review-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border: 1px solid #f1f5f9;
        transition: 0.3s;
    }
    .review-card:hover { border-color: #e2e8f0; transform: translateY(-3px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); }
</style>

<!-- Hero Section -->
<div class="hero-view">
    <a href="/browse" class="btn-back-float"><i class="fas fa-arrow-left me-2"></i> Kembali ke Jelajah</a>
    <img src="<?= base_url('uploads/places/' . ($photos[0]['filename'] ?? 'default.jpg')) ?>" alt="<?= esc($place['name']) ?>">
    <div class="hero-view-overlay">
        <div class="container">
            <span class="badge bg-primary px-3 py-2 rounded-pill mb-3 fw-bold"><?= esc($place['category_name']) ?></span>
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="display-3 fw-800 text-dark mb-0"><?= esc($place['name']) ?></h1>
                <form action="/favorites/toggle/<?= $place['id'] ?>" method="POST">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn <?= $isFavorited ? 'btn-danger' : 'btn-outline-danger' ?> btn-lg rounded-pill px-4 fw-bold shadow-sm">
                        <i class="fas fa-heart me-2"></i> <?= $isFavorited ? 'Hapus Favorit' : 'Tambah Favorit' ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <!-- Info Horizontal -->
    <div class="info-strip">
        <div class="info-strip-item"><i class="fas fa-star text-warning"></i> <?= number_format($place['average_rating'], 1) ?> Rating</div>
        <div class="info-strip-item"><i class="fas fa-map-marker-alt"></i> Tembalang, Semarang</div>
        <div class="info-strip-item"><i class="fas fa-clock"></i> <?= esc($place['opening_hours'] ?? '09:00 - 21:00') ?></div>
        <div class="info-strip-item"><i class="fas fa-wallet"></i> <?= esc($place['price_range'] ?? 'Rp 10k - 50k') ?></div>
    </div>

    <!-- Deskripsi -->
    <div class="section-card">
        <h4 class="fw-bold mb-4">Deskripsi Tempat</h4>
        <p class="text-muted lh-lg fs-5"><?= nl2br(esc($place['description'])) ?></p>
        
        <?php if (count($photos) > 1): ?>
            <div class="gallery-grid mt-5">
                <?php foreach($photos as $p): ?>
                    <img src="<?= base_url('uploads/places/' . $p['filename']) ?>" class="shadow-sm" alt="Foto">
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Berikan Ulasan (Full-Width) -->
    <div class="section-card">
        <h4 class="fw-bold mb-4">Berikan Ulasan</h4>
        
        <?php if (session()->has('user_id')): ?>
            <form action="/reviews/store/<?= $place['id'] ?>" method="POST">
                <?= csrf_field() ?>
                <div class="mb-4">
                    <label class="form-label fw-600 text-muted mb-2">Rating Kamu</label>
                    <div class="star-rating">
                        <input type="radio" id="star5" name="rating" value="5" required /><label for="star5" title="5 stars"><i class="fas fa-star"></i></label>
                        <input type="radio" id="star4" name="rating" value="4" /><label for="star4" title="4 stars"><i class="fas fa-star"></i></label>
                        <input type="radio" id="star3" name="rating" value="3" /><label for="star3" title="3 stars"><i class="fas fa-star"></i></label>
                        <input type="radio" id="star2" name="rating" value="2" /><label for="star2" title="2 stars"><i class="fas fa-star"></i></label>
                        <input type="radio" id="star1" name="rating" value="1" /><label for="star1" title="1 star"><i class="fas fa-star"></i></label>
                    </div>
                </div>
                <div class="mb-4">
                    <label for="review_text" class="form-label fw-600 text-muted mb-2">Komentar</label>
                    <textarea class="form-control border-0 bg-light p-3" id="review_text" name="review_text" rows="4" placeholder="Ceritakan pengalaman kuliner kamu di sini..." required style="border-radius: 15px;"></textarea>
                </div>
                <button type="submit" class="btn btn-navy">Kirim Ulasan</button>
            </form>
        <?php else: ?>
            <div class="text-center py-4 bg-light rounded-4">
                <p class="text-muted mb-3">Silakan login untuk memberikan rating dan ulasan.</p>
                <a href="/login" class="btn btn-primary rounded-pill px-4">Login Sekarang</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Peta -->
    <div class="section-card p-0 overflow-hidden" style="height: 450px;">
        <iframe width="100%" height="100%" frameborder="0" src="https://maps.google.com/maps?q=<?= $place['latitude'] ?>,<?= $place['longitude'] ?>&z=17&output=embed"></iframe>
    </div>

    <!-- Daftar Ulasan -->
    <div class="section-card mt-4">
        <h4 class="fw-bold mb-5">Ulasan Pengunjung (<?= count($reviews) ?>)</h4>
        
        <?php if (count($reviews) > 0): ?>
            <div class="row">
                <?php foreach ($reviews as $r): ?>
                    <div class="col-12">
                        <div class="review-card">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <div class="fw-bold text-dark fs-5 mb-1"><?= esc($r['reviewer_name']) ?></div>
                                    <div class="text-muted small">
                                        <i class="far fa-calendar-alt me-1"></i> 
                                        <?= date('d M Y', strtotime($r['created_at'])) ?>
                                    </div>
                                </div>
                                <div class="text-warning">
                                    <?php for($i=1; $i<=5; $i++): ?>
                                        <i class="<?= $i <= $r['rating'] ? 'fas' : 'far' ?> fa-star"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <p class="text-muted mb-0 lh-base">"<?= esc($r['review_text']) ?>"</p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-comment-slash fa-3x text-light mb-3"></i>
                <p class="text-muted">Belum ada ulasan untuk tempat ini.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>

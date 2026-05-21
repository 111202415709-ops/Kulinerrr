<?= $this->extend('layout/user_layout') ?>

<?= $this->section('content') ?>

<style>
    /* Hero Section with Food Image */
    .hero-section {
        position: relative;
        background: url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1920&q=80') no-repeat center center;
        background-size: cover;
        padding: 8rem 0 10rem;
        color: white;
        text-align: center;
        margin-bottom: -5rem;
    }
    
    .hero-overlay {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(to bottom, rgba(17, 24, 39, 0.7), rgba(17, 24, 39, 0.4));
    }
    
    .hero-content {
        position: relative;
        z-index: 2;
    }
    
    /* Glassmorphism Filter Bar */
    .filter-pills-container {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 30px;
        padding: 2rem;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        position: relative;
        z-index: 10;
        margin-bottom: 5rem;
    }
    
    .cat-item {
        text-decoration: none;
        color: #374151;
        display: flex;
        flex-direction: column;
        align-items: center;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        padding: 1.25rem;
        border-radius: 25px;
    }
    .cat-item:hover { 
        background: #4f46e5; 
        color: white; 
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(79, 70, 229, 0.3);
    }
    .cat-icon {
        width: 70px; height: 70px;
        background: white;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.8rem; margin-bottom: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: 0.3s;
    }
    .cat-item:hover .cat-icon { 
        background: rgba(255, 255, 255, 0.2); 
        color: white; 
        transform: scale(1.1);
    }

    /* Visual Grid Modernized */
    .section-title {
        font-weight: 800;
        color: #111827;
        margin-bottom: 2rem;
        position: relative;
        display: inline-block;
    }
    .section-title::after {
        content: '';
        position: absolute;
        bottom: -10px; left: 0;
        width: 60px; height: 5px;
        background: #4f46e5;
        border-radius: 10px;
    }

    .visual-card {
        border-radius: 30px;
        overflow: hidden;
        border: none;
        box-shadow: 0 15px 35px rgba(0,0,0,0.06);
        transition: all 0.5s ease;
        height: 100%;
        background: #fff;
        position: relative;
    }
    .visual-card:hover { 
        transform: translateY(-15px); 
        box-shadow: 0 30px 60px rgba(0,0,0,0.12); 
    }
    .card-img-box { 
        height: 350px; 
        position: relative; 
        overflow: hidden;
    }
    .card-img-box img { 
        width: 100%; height: 100%; 
        object-fit: cover; 
        transition: 0.8s ease;
    }
    .visual-card:hover .card-img-box img {
        transform: scale(1.1);
    }
    .card-overlay-name {
        position: absolute;
        bottom: 0; left: 0; right: 0;
        padding: 3rem 1.5rem 1.5rem;
        background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0.6) 50%, transparent 100%);
        color: white;
        transition: 0.3s;
    }
    .card-overlay-name h5 { font-weight: 800; margin: 0; font-size: 1.35rem; letter-spacing: -0.5px; }
    
    .rating-badge {
        position: absolute;
        top: 1.5rem; right: 1.5rem;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(5px);
        color: #111827;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-weight: 800;
        font-size: 0.9rem;
        z-index: 5;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .badge-category {
        background: rgba(79, 70, 229, 0.2);
        color: #4f46e5;
        border: 1px solid rgba(79, 70, 229, 0.3);
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
</style>

<div class="hero-section">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <h1 class="display-3 fw-800 mb-3">Temukan Rasa Terbaik di <span class="text-primary">Tembalang</span></h1>
        <p class="lead opacity-90 fs-4 mb-0">Eksplorasi kuliner terpercaya di sekitar kampus Universitas Diponegoro</p>
    </div>
</div>

<div class="container">
    <!-- Filter Bar -->
    <div class="filter-pills-container">
        <div class="row g-4 justify-content-center text-center">
            <div class="col-4 col-md-2">
                <a href="/browse" class="cat-item">
                    <div class="cat-icon"><i class="fas fa-th-large"></i></div>
                    <span class="small fw-bold">Semua</span>
                </a>
            </div>
            <?php 
                $icons = [
                    'makanan' => 'fa-utensils', 
                    'minuman' => 'fa-glass-cheers', 
                    'kafe'    => 'fa-coffee', 
                    'snack'   => 'fa-cookie-bite',
                    'warung'  => 'fa-store'
                ];
                foreach ($categories as $cat): 
                    $slug = strtolower($cat['name']);
                    $icon = 'fa-utensils';
                    foreach($icons as $k => $v) if(strpos($slug, $k) !== false) $icon = $v;
            ?>
                <div class="col-4 col-md-2">
                    <a href="/browse?category=<?= $cat['id'] ?>" class="cat-item">
                        <div class="cat-icon"><i class="fas <?= $icon ?>"></i></div>
                        <span class="small fw-bold text-truncate w-100"><?= esc($cat['name']) ?></span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Recommendations Section -->
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h2 class="section-title">Pilihan Terpopuler</h2>
            <p class="text-muted">Tempat makan yang paling banyak dikunjungi minggu ini</p>
        </div>
        <a href="/browse" class="btn btn-outline-primary rounded-pill px-4 fw-bold mb-3 d-none d-md-block">Lihat Semua <i class="fas fa-arrow-right ms-2"></i></a>
    </div>

    <!-- Visual Grid -->
    <div class="row g-4 mb-5">
        <?php foreach ($featuredPlaces as $place): ?>
            <div class="col-12 col-sm-6 col-lg-3">
                <?php 
                    $isLoggedIn = session()->has('user_id');
                    $targetUrl = $isLoggedIn ? base_url('detail/' . $place['slug']) : base_url('login');
                    
                    // Default appetizing image if primary_photo is missing or is 'default.jpg'
                    $displayPhoto = base_url('uploads/places/' . ($place['primary_photo'] ?? 'default.jpg'));
                    if (!isset($place['primary_photo']) || $place['primary_photo'] == 'default.jpg') {
                        // Use a variety of food images based on place name or category
                        $seed = hexdec(substr(md5($place['name']), 0, 4));
                        $displayPhoto = "https://images.unsplash.com/photo-" . (1546069901 + ($seed % 100000)) . "?auto=format&fit=crop&w=800&q=80";
                        // Fallback to a guaranteed good food image if the above pattern is risky
                        $displayPhoto = "https://source.unsplash.com/featured/800x1000/?food,restaurant&sig=" . $place['id'];
                        // Since source.unsplash.com is legacy, using images.unsplash.com with specific IDs or keyword query
                        $displayPhoto = "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80";
                    }
                ?>
                <a href="<?= $targetUrl ?>" class="text-decoration-none" <?= !$isLoggedIn ? 'onclick="return confirm(\'Ingin melihat detail lengkap? Login yuk!\')"' : '' ?>>
                    <div class="visual-card">
                        <div class="rating-badge">
                            <i class="fas fa-star text-warning me-1"></i> <?= number_format($place['average_rating'], 1) ?>
                        </div>
                        <div class="card-img-box">
                            <img src="<?= $displayPhoto ?>" alt="<?= esc($place['name']) ?>">
                            <div class="card-overlay-name">
                                <span class="badge badge-category mb-2"><?= esc($place['category_name']) ?></span>
                                <h5><?= esc($place['name']) ?></h5>
                                <div class="mt-2 small opacity-75">
                                    <i class="fas fa-map-marker-alt me-1"></i> <?= explode(',', $place['address'])[0] ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Info Section -->
    <div class="row g-4 mb-5 align-items-center bg-white rounded-30 shadow-soft p-4 p-md-5 mx-0">
        <div class="col-md-6">
            <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-30 shadow" alt="Experience">
        </div>
        <div class="col-md-6 ps-md-5">
            <h2 class="fw-800 mb-4">Kenapa Memilih <span class="text-primary">Tembalang Kuliner?</span></h2>
            <div class="d-flex mb-4">
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle me-3" style="height: fit-content;">
                    <i class="fas fa-check-circle fa-lg"></i>
                </div>
                <div>
                    <h5>Review Terverifikasi</h5>
                    <p class="text-muted">Semua ulasan berasal dari mahasiswa dan pengunjung asli yang sudah pernah mencoba.</p>
                </div>
            </div>
            <div class="d-flex mb-4">
                <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle me-3" style="height: fit-content;">
                    <i class="fas fa-camera fa-lg"></i>
                </div>
                <div>
                    <h5>Katalog Visual</h5>
                    <p class="text-muted">Lihat foto asli menu dan suasana tempat sebelum kamu berangkat ke lokasi.</p>
                </div>
            </div>
            <div class="d-flex">
                <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle me-3" style="height: fit-content;">
                    <i class="fas fa-map-marked-alt fa-lg"></i>
                </div>
                <div>
                    <h5>Peta Interaktif</h5>
                    <p class="text-muted">Temukan lokasi terdekat dengan fitur navigasi langsung ke Google Maps.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

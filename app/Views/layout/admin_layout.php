<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin Panel') ?> - Tembalang Kuliner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root { --sidebar-width: 250px; }
        body { background: #f8f9fa; font-family: 'Inter', sans-serif; }
        
        /* Sidebar Styles */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            background: #212529;
            color: #fff;
            z-index: 1000;
        }
        .sidebar-brand { padding: 1.5rem; background: #15171a; font-weight: 700; border-bottom: 1px solid #2d3238; }
        .nav-admin-link {
            padding: 0.8rem 1.5rem;
            color: #adb5bd;
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: all 0.2s;
        }
        .nav-admin-link:hover { color: #fff; background: rgba(255,255,255,0.05); }
        .nav-admin-link.active { color: #fff; background: #0d6efd; }
        .nav-admin-link i { font-size: 1.1rem; margin-right: 12px; }

        /* Content Area */
        #content-wrapper { margin-left: var(--sidebar-width); }
        .admin-navbar { background: #fff; border-bottom: 1px solid #e9ecef; padding: 0.75rem 2rem; }
        .main-container { padding: 2rem; }
        .page-header { margin-bottom: 2rem; }
        .card { border: none; border-radius: 12px; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); }
    </style>
</head>
<body>

<!-- Sidebar -->
<div id="sidebar">
    <div class="sidebar-brand">
        <i class="bi bi-geo-alt-fill text-primary me-2"></i> Admin Panel
    </div>
    <div class="mt-3">
        <a href="/admin/dashboard" class="nav-admin-link <?= url_is('admin/dashboard') ? 'active' : '' ?>">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>
        <a href="/admin/places" class="nav-admin-link <?= url_is('admin/places') ? 'active' : '' ?>">
            <i class="bi bi-shop"></i> Kelola Tempat
        </a>
        <a href="/admin/categories" class="nav-admin-link <?= url_is('admin/categories*') ? 'active' : '' ?>">
            <i class="bi bi-tags"></i> Kelola Kategori
        </a>
        <a href="/admin/tags" class="nav-admin-link <?= url_is('admin/tags*') ? 'active' : '' ?>">
            <i class="bi bi-hash"></i> Kelola Tags
        </a>
        <a href="/admin/reviews" class="nav-admin-link <?= url_is('admin/reviews*') ? 'active' : '' ?>">
            <i class="bi bi-chat-left-text"></i> Moderasi Review
        </a>
        <hr class="mx-3 opacity-10">
        <a href="/" class="nav-admin-link"><i class="bi bi-box-arrow-up-right"></i> Lihat Website</a>
        <a href="/logout" class="nav-admin-link text-danger"><i class="bi bi-box-arrow-right"></i> Keluar</a>
    </div>
</div>

<div id="content-wrapper">
    <!-- Navbar -->
    <nav class="admin-navbar d-flex justify-content-between align-items-center">
        <a href="/admin/dashboard" class="text-decoration-none text-dark fw-bold">
            Panel Administrasi - Tembalang Kuliner
        </a>
        <div class="d-flex align-items-center">
            <span class="me-3 small text-muted"><?= esc(session()->get('username')) ?></span>
            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                <i class="bi bi-person"></i>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-container">
        <!-- Flash Messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 mb-4"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

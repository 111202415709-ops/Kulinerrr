<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin Panel') ?> - Kuliner App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root { --sidebar-width: 260px; }
        body { background: #f4f7f6; overflow-x: hidden; }
        
        /* Sidebar Styles */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #2c3e50;
            color: white;
            z-index: 1000;
            transition: all 0.3s;
        }
        .sidebar-header { padding: 1.5rem; background: #1a252f; }
        .nav-link-admin {
            padding: 0.8rem 1.5rem;
            color: rgba(255,255,255,0.7);
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: all 0.2s;
        }
        .nav-link-admin:hover { color: white; background: rgba(255,255,255,0.1); }
        .nav-link-admin.active {
            color: white;
            background: #3498db;
            border-left: 4px solid #fff;
        }
        .nav-link-admin i { font-size: 1.2rem; margin-right: 15px; }

        /* Main Content Styles */
        #main-content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            min-height: 100vh;
        }
        .admin-navbar {
            margin-left: var(--sidebar-width);
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .breadcrumb-item a { text-decoration: none; color: #7f8c8d; }
        .breadcrumb-item.active { color: #2c3e50; font-weight: 600; }
        
        @media (max-width: 992px) {
            #sidebar { margin-left: calc(-1 * var(--sidebar-width)); }
            #main-content, .admin-navbar { margin-left: 0; }
            #sidebar.active { margin-left: 0; }
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div id="sidebar">
    <div class="sidebar-header">
        <h4 class="mb-0 fw-bold"><i class="bi bi-shield-lock me-2"></i>AdminPanel</h4>
    </div>
    <div class="py-4">
        <a href="/admin/dashboard" class="nav-link-admin <?= url_is('admin/dashboard') ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <div class="text-uppercase small px-4 mt-4 mb-2 text-muted" style="font-size: 0.7rem; letter-spacing: 1px;">Moderasi</div>
        <a href="/admin/places?status=pending" class="nav-link-admin <?= url_is('admin/places?status=pending') ? 'active' : '' ?>">
            <i class="bi bi-hourglass-split"></i> Pending Places
        </a>
        <a href="/admin/reviews" class="nav-link-admin <?= url_is('admin/reviews*') ? 'active' : '' ?>">
            <i class="bi bi-chat-dots"></i> Review Moderation
        </a>
        
        <div class="text-uppercase small px-4 mt-4 mb-2 text-muted" style="font-size: 0.7rem; letter-spacing: 1px;">Manajemen Data</div>
        <a href="/admin/places" class="nav-link-admin <?= (url_is('admin/places') && !request()->getGet('status')) ? 'active' : '' ?>">
            <i class="bi bi-shop"></i> Semua Kuliner
        </a>
        <a href="/admin/categories" class="nav-link-admin <?= url_is('admin/categories*') ? 'active' : '' ?>">
            <i class="bi bi-tags"></i> Kategori
        </a>
        <a href="/admin/tags" class="nav-link-admin <?= url_is('admin/tags*') ? 'active' : '' ?>">
            <i class="bi bi-hash"></i> Tag / Fitur
        </a>

        <div class="mt-5 px-4">
            <a href="/" class="btn btn-sm btn-outline-light w-100 mb-2"><i class="bi bi-house me-2"></i>Lihat Web</a>
            <a href="/logout" class="btn btn-sm btn-danger w-100"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
        </div>
    </div>
</div>

<!-- Main Content -->
<div id="main-content">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/admin/dashboard">Admin</a></li>
            <?php if (isset($breadcrumb)): ?>
                <?php foreach ($breadcrumb as $label => $link): ?>
                    <?php if ($link): ?>
                        <li class="breadcrumb-item"><a href="<?= $link ?>"><?= $label ?></a></li>
                    <?php else: ?>
                        <li class="breadcrumb-item active"><?= $label ?></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </ol>
    </nav>

    <!-- Flash Messages -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Render Content -->
    <?= $this->renderSection('content') ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

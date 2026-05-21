<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Dashboard') ?> - Tembalang Kuliner</title>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #4f46e5;
            --navy-dark: #111827;
            --bg-color: #f3f4f6;
            --card-radius: 12px;
        }
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--bg-color); 
            color: #1f2937;
            overflow-x: hidden;
        }
        
        /* Sidebar Logic */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: var(--navy-dark);
            color: #d1d5db;
            z-index: 1040;
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
        }
        .sidebar-brand { 
            padding: 1.5rem; 
            font-size: 1.25rem;
            font-weight: 700; 
            color: #fff;
            border-bottom: 1px solid #374151;
            display: flex;
            align-items: center;
            text-decoration: none;
        }
        
        /* Content Wrapper Control */
        #main-wrapper { 
            margin-left: var(--sidebar-width); 
            min-height: 100vh; 
            display: flex; 
            flex-direction: column;
            transition: margin-left 0.3s;
        }
        
        /* FULL WIDTH CLASS */
        body.no-sidebar #sidebar { left: calc(-1 * var(--sidebar-width)); }
        body.no-sidebar #main-wrapper { margin-left: 0; }

        .top-navbar {
            background: #fff;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            z-index: 1030;
            position: sticky;
            top: 0;
        }

        .content-area { padding: 2rem; flex-grow: 1; }
        .card { border: none; border-radius: var(--card-radius); box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }
    </style>
</head>
<body class="<?= (isset($hideSidebar) && $hideSidebar === true) ? 'no-sidebar' : '' ?>">

<?php $role = session()->get('role') ?? 'pengunjung'; ?>

<!-- Sidebar -->
<div id="sidebar">
    <a href="/" class="sidebar-brand"><i class="bi bi-geo-alt-fill text-primary me-2"></i> Tembalang Kuliner</a>
    <div class="p-3">
        <?php if ($role === 'admin'): ?>
            <a href="/admin/dashboard" class="btn btn-outline-light w-100 mb-2">Admin Panel</a>
        <?php elseif ($role === 'contributor'): ?>
            <a href="/contributor/dashboard" class="btn btn-outline-light w-100 mb-2">Dashboard Saya</a>
        <?php endif; ?>
        <a href="/" class="btn btn-primary w-100">Beranda</a>
    </div>
</div>

<div id="main-wrapper">
    <header class="top-navbar">
        <div class="fw-bold fs-5 text-dark">TEMBALANG KULINER</div>
        <div class="d-flex align-items-center gap-3">
            <?php if (session()->has('user_id')): ?>
                <span class="small text-muted d-none d-md-inline"><?= esc(session()->get('username')) ?></span>
                <a href="/logout" class="btn btn-sm btn-outline-danger px-3">Keluar</a>
            <?php else: ?>
                <a href="/login" class="btn btn-sm btn-primary px-4 rounded-pill">Login</a>
            <?php endif; ?>
        </div>
    </header>

    <main class="content-area">
        <?= $this->renderSection('content') ?>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

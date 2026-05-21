<?= $this->extend('layout/main_layout') ?>

<?= $this->section('content') ?>

<div class="card border-0 shadow-sm p-5 text-center" style="border-radius: 20px;">
    <div class="card-body">
        <div class="spinner-border text-primary mb-3" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <h4 class="fw-bold">Mengalihkan ke Dashboard Anda...</h4>
        <p class="text-muted">Harap tunggu sebentar, sistem sedang menyiapkan data sesuai hak akses Anda.</p>
    </div>
</div>

<script>
    // Fallback redirect if controller doesn't handle it
    setTimeout(() => {
        window.location.href = "<?= (session()->get('role') === 'admin') ? '/admin/dashboard' : '/contributor/dashboard' ?>";
    }, 500);
</script>

<?= $this->endSection() ?>

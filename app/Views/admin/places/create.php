<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>

<h2 class="mb-4"><i class="bi bi-plus-circle"></i> Tambah Tempat Kuliner (Admin)</h2>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <form action="/admin/places/store" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">🏪 Nama Toko / Warung *</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Nasi Kapau Mulawarman" value="<?= old('name') ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">🏷️ Kategori *</label>
                    <select name="category_id" class="form-select" required>
                        <option value="" selected disabled>-- Pilih Kategori --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= old('category_id') == $cat['id'] ? 'selected' : '' ?>>
                                <?= esc($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">📍 Alamat Lengkap *</label>
                <textarea name="address" class="form-control" rows="2" placeholder="Jl. Sirojudin No. 12, Tembalang" required><?= old('address') ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">📞 Nomor Telepon</label>
                    <input type="text" name="phone" class="form-control" value="<?= old('phone') ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">⏰ Jam Buka</label>
                    <input type="text" name="opening_hours" class="form-control" value="<?= old('opening_hours', '09:00 - 21:00') ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">💰 Rentang Harga</label>
                    <input type="text" name="price_range" class="form-control" value="<?= old('price_range', 'Rp 10.000 - Rp 50.000') ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Latitude</label>
                    <input type="text" name="latitude" class="form-control" value="<?= old('latitude', '-7.0520') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Longitude</label>
                    <input type="text" name="longitude" class="form-control" value="<?= old('longitude', '110.4371') ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">📝 Deskripsi</label>
                <textarea name="description" class="form-control" rows="4"><?= old('description') ?></textarea>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">📸 Foto Utama *</label>
                <input type="file" name="primary_photo" class="form-control" required>
                <div class="form-text small">Unggah foto terbaik untuk cover. Format: JPG, PNG, WEBP. Maks 2MB.</div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Tags</label>
                <div class="border rounded p-3 bg-light">
                    <?php foreach ($tags as $tag): ?>
                        <div class="form-check form-check-inline">
                            <input type="checkbox" name="tags[]" value="<?= $tag['id'] ?>" class="form-check-input" id="tag_<?= $tag['id'] ?>">
                            <label for="tag_<?= $tag['id'] ?>" class="form-check-label small"><?= esc($tag['name']) ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-circle me-2"></i>Simpan Tempat</button>
                <a href="/admin/places" class="btn btn-light border px-4">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

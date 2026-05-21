<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>

<h2 class="mb-4"><i class="bi bi-pencil-square"></i> Edit Tempat Kuliner (Admin)</h2>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <form action="/admin/places/update/<?= $place['id'] ?>" method="POST">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">🏪 Nama Toko / Warung *</label>
                    <input type="text" name="name" class="form-control" value="<?= old('name', $place['name']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">🏷️ Kategori *</label>
                    <select name="category_id" class="form-select" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= old('category_id', $place['category_id']) == $cat['id'] ? 'selected' : '' ?>>
                                <?= esc($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">📍 Alamat Lengkap *</label>
                <textarea name="address" class="form-control" rows="2" required><?= old('address', $place['address']) ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">📞 Nomor Telepon</label>
                    <input type="text" name="phone" class="form-control" value="<?= old('phone', $place['phone']) ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">⏰ Jam Buka</label>
                    <input type="text" name="opening_hours" class="form-control" value="<?= old('opening_hours', $place['opening_hours']) ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">💰 Rentang Harga</label>
                    <input type="text" name="price_range" class="form-control" value="<?= old('price_range', $place['price_range']) ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Latitude</label>
                    <input type="text" name="latitude" class="form-control" value="<?= old('latitude', $place['latitude']) ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Longitude</label>
                    <input type="text" name="longitude" class="form-control" value="<?= old('longitude', $place['longitude']) ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Status Publikasi</label>
                    <select name="status" class="form-select fw-bold">
                        <option value="pending" <?= $place['status'] === 'pending' ? 'selected' : '' ?>>Pending (Moderasi)</option>
                        <option value="approved" <?= $place['status'] === 'approved' ? 'selected' : '' ?>>Approved (Tayang)</option>
                        <option value="rejected" <?= $place['status'] === 'rejected' ? 'selected' : '' ?>>Rejected (Ditolak)</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">📝 Deskripsi</label>
                <textarea name="description" class="form-control" rows="4"><?= old('description', $place['description']) ?></textarea>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">📸 Foto Utama (Opsional)</label>
                <div class="mb-3">
                    <?php 
                    $primaryPhoto = null;
                    foreach($photos as $p) if($p['is_primary']) $primaryPhoto = $p['filename'];
                    ?>
                    <?php if ($primaryPhoto): ?>
                        <div class="mb-2">
                            <small class="text-muted d-block mb-1">Foto saat ini:</small>
                            <img src="<?= base_url('uploads/places/' . $primaryPhoto) ?>" class="img-thumbnail" style="height: 150px;">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="primary_photo" class="form-control">
                    <div class="form-text small">Unggah jika ingin mengganti foto utama. Format: JPG, PNG, WEBP. Maks 2MB.</div>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Tags</label>
                <div class="border rounded p-3 bg-light">
                    <?php foreach ($tags as $tag): ?>
                        <div class="form-check form-check-inline">
                            <input type="checkbox" name="tags[]" value="<?= $tag['id'] ?>" class="form-check-input" id="tag_<?= $tag['id'] ?>"
                                <?= in_array($tag['id'], $selectedTags) ? 'checked' : '' ?>>
                            <label for="tag_<?= $tag['id'] ?>" class="form-check-label small"><?= esc($tag['name']) ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success px-4"><i class="bi bi-save me-2"></i>Update Data</button>
                <a href="/admin/places" class="btn btn-light border px-4">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

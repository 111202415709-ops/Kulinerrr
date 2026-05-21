<?= $this->extend('layout/user_layout') ?>

<?= $this->section('content') ?>

<!-- Leaflet CSS (Gratis & Stabil) -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>

<style>
    .section-card { background: white; border-radius: 20px; padding: 2.5rem; margin-bottom: 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.02); }
    .form-label { font-weight: 700; color: #475569; margin-bottom: 0.5rem; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.5px; }
    .form-control, .form-select { border-radius: 12px; padding: 0.75rem 1rem; border: 1px solid #e2e8f0; background-color: #f8fafc; }
    .form-control:focus { background-color: #fff; border-color: #3b82f6; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1); }
    .btn-navy { background-color: #0f172a; color: white; padding: 0.8rem 2rem; border-radius: 12px; font-weight: 600; border: none; transition: 0.3s; }
    .btn-navy:hover { background-color: #1e293b; color: white; transform: translateY(-2px); }
    #map { height: 400px; border-radius: 15px; border: 1px solid #e2e8f0; z-index: 1; }
</style>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="fw-800 text-dark mb-1">Edit Tempat Kuliner</h1>
            <p class="text-muted mb-0">Solusi Peta Stabil: Menggunakan OpenStreetMap (Leaflet).</p>
        </div>
        <a href="/contributor/dashboard" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="fas fa-arrow-left me-2"></i> Kembali ke Dashboard
        </a>
    </div>

    <!-- FORM ACTION ARAHKAN KE UPDATE (POST) -->
    <form action="<?= base_url('contributor/places/update/' . $place['id']) ?>" method="POST" id="editForm">
        <?= csrf_field() ?>
        
        <div class="row g-4">
            <!-- Kolom Kiri: Data Text -->
            <div class="col-lg-7">
                <div class="section-card h-100">
                    <h4 class="fw-bold mb-4 text-dark"><i class="fas fa-info-circle me-2 text-primary"></i>Informasi Utama</h4>
                    
                    <div class="mb-4">
                        <label class="form-label">Nama Tempat <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="<?= old('name', $place['name']) ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= old('category_id', $place['category_id']) == $cat['id'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea name="address" id="addressInput" class="form-control" rows="2" placeholder="Jl. Sirojudin No. XX, Tembalang, Semarang" required><?= old('address', $place['address']) ?></textarea>
                        <small class="text-muted mt-2 d-block"><i class="fas fa-info-circle me-1"></i> Sesuaikan titik merah pada peta di samping agar lokasi makin akurat.</small>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Jam Operasional</label>
                            <input type="text" name="opening_hours" class="form-control" value="<?= old('opening_hours', $place['opening_hours']) ?>" placeholder="Misal: 09:00 - 21:00">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Rentang Harga</label>
                            <input type="text" name="price_range" class="form-control" value="<?= old('price_range', $place['price_range']) ?>" placeholder="Misal: Rp 15k - 50k">
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label">Deskripsi Singkat</label>
                        <textarea name="description" class="form-control" rows="5" placeholder="Ceritakan keunikan menu atau suasana di sini..."><?= old('description', $place['description']) ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Peta & Koordinat -->
            <div class="col-lg-5">
                <div class="section-card h-100">
                    <h4 class="fw-bold mb-4 text-dark"><i class="fas fa-map-marked-alt me-2 text-danger"></i>Lokasi Presisi (Geser Pin)</h4>
                    
                    <!-- Container Peta -->
                    <div id="map" class="mb-4 shadow-sm"></div>

                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <label class="form-label">Latitude <span class="text-danger">*</span></label>
                            <input type="text" name="latitude" id="latInput" class="form-control font-monospace small" value="<?= old('latitude', $place['latitude']) ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Longitude <span class="text-danger">*</span></label>
                            <input type="text" name="longitude" id="lngInput" class="form-control font-monospace small" value="<?= old('longitude', $place['longitude']) ?>" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Fasilitas (Tags)</label>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($tags as $tag): ?>
                                <div class="form-check border rounded-pill px-3 py-1 bg-light shadow-none transition-all hover-shadow">
                                    <input class="form-check-input" type="checkbox" name="tags[]" value="<?= $tag['id'] ?>" id="tag_<?= $tag['id'] ?>" <?= in_array($tag['id'], $selectedTags) ? 'checked' : '' ?>>
                                    <label class="form-check-label small fw-600" for="tag_<?= $tag['id'] ?>">
                                        <?= esc($tag['name']) ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="pt-4 border-top">
                        <button type="submit" class="btn btn-navy w-100 mb-3 py-3 fs-5 shadow-sm">
                            <i class="fas fa-save me-2"></i> Simpan Perubahan
                        </button>
                        <a href="/contributor/dashboard" class="btn btn-light w-100 py-2 text-muted text-decoration-none text-center d-block rounded-3">Batal</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Leaflet JS (Gratis & Bebas Error API Key) -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<script>
    // 1. Ambil koordinat dari database (Data Lama)
    const initialLat = parseFloat(document.getElementById('latInput').value) || -7.0505;
    const initialLng = parseFloat(document.getElementById('lngInput').value) || 110.4395;
    
    const map = L.map('map').setView([initialLat, initialLng], 16);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // 2. Tambah Marker yang Bisa Digeser (Draggable)
    let marker = L.marker([initialLat, initialLng], {
        draggable: true
    }).addTo(map);

    // 3. SYNC: Marker Digeser -> Update Input Latitude/Longitude
    marker.on('dragend', function(e) {
        const position = marker.getLatLng();
        document.getElementById('latInput').value = position.lat.toFixed(7);
        document.getElementById('lngInput').value = position.lng.toFixed(7);
    });

    // 4. SYNC: Peta Diklik -> Pindahkan Marker & Update Input
    map.on('click', function(e) {
        const lat = e.latlng.lat;
        const lng = e.latlng.lng;
        marker.setLatLng([lat, lng]);
        document.getElementById('latInput').value = lat.toFixed(7);
        document.getElementById('lngInput').value = lng.toFixed(7);
    });

    // 5. SYNC: Angka di Input Diubah Manual -> Marker Pindah
    function updateMarkerFromInput() {
        const lat = parseFloat(document.getElementById('latInput').value);
        const lng = parseFloat(document.getElementById('lngInput').value);
        if (!isNaN(lat) && !isNaN(lng)) {
            marker.setLatLng([lat, lng]);
            map.panTo([lat, lng]);
        }
    }

    document.getElementById('latInput').addEventListener('input', updateMarkerFromInput);
    document.getElementById('lngInput').addEventListener('input', updateMarkerFromInput);
</script>

<?= $this->endSection() ?>

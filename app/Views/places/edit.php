<?= $this->extend('layout/main_layout') ?>

<?= $this->section('content') ?>

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>

<div class="breadcrumb-custom">
    <a href="/contributor/dashboard">Dashboard</a> <span class="separator">/</span> Edit Tempat Kuliner
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="page-title"><i class="bi bi-pencil-square me-2 text-primary"></i>Edit Tempat Kuliner</h2>
    <a href="/contributor/dashboard" class="btn btn-outline-secondary btn-sm rounded-pill px-3 shadow-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card shadow border-0">
    <div class="card-body p-4 p-md-5">
        <form action="/contributor/places/update/<?= $place['id'] ?>" method="POST" id="placeForm">
            <?= csrf_field() ?>
            
            <div class="row g-4">
                <!-- Data Utama -->
                <div class="col-lg-7">
                    <h5 class="fw-bold mb-3 border-bottom pb-2 text-dark">Informasi Dasar</h5>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Nama Warung / Resto <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control form-control-lg bg-light border-0 shadow-none" placeholder="Contoh: Nasi Goreng Pak Man" value="<?= old('name', $place['name']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Kategori <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select bg-light border-0 shadow-none" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= old('category_id', $place['category_id']) == $cat['id'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea name="address" id="addressInput" class="form-control bg-light border-0 shadow-none" rows="3" placeholder="Jl. Sirojudin No. XX, Tembalang, Semarang" required><?= old('address', $place['address']) ?></textarea>
                        <small class="text-muted mt-1 d-block"><i class="bi bi-info-circle me-1"></i> Ketik alamat untuk mencari koordinat otomatis.</small>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted text-uppercase">Jam Operasional</label>
                            <input type="text" name="opening_hours" class="form-control bg-light border-0 shadow-none" placeholder="09:00 - 21:00" value="<?= old('opening_hours', $place['opening_hours']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted text-uppercase">Rentang Harga</label>
                            <input type="text" name="price_range" class="form-control bg-light border-0 shadow-none" placeholder="Rp 10.000 - Rp 30.000" value="<?= old('price_range', $place['price_range']) ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Deskripsi / Keunggulan</label>
                        <textarea name="description" class="form-control bg-light border-0 shadow-none" rows="4" placeholder="Ceritakan apa yang spesial dari tempat ini..."><?= old('description', $place['description']) ?></textarea>
                    </div>
                </div>

                <!-- Lokasi & Peta -->
                <div class="col-lg-5">
                    <h5 class="fw-bold mb-3 border-bottom pb-2 text-dark">Lokasi Peta</h5>
                    
                    <div id="map" class="rounded-3 shadow-sm mb-3" style="height: 300px; border: 1px solid #dee2e6;"></div>

                    <div class="card bg-white border shadow-none mb-3">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3 small text-uppercase">Koordinat Akurat</h6>
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="small text-muted">Latitude</label>
                                    <input type="text" name="latitude" id="latInput" class="form-control form-control-sm bg-light border-0" value="<?= old('latitude', $place['latitude']) ?>" required>
                                </div>
                                <div class="col-6">
                                    <label class="small text-muted">Longitude</label>
                                    <input type="text" name="longitude" id="lngInput" class="form-control form-control-sm bg-light border-0" value="<?= old('longitude', $place['longitude']) ?>" required>
                                </div>
                            </div>
                            <div id="geocodingStatus" class="mt-2 small d-none text-primary">
                                <div class="spinner-border spinner-border-sm me-1" role="status"></div>
                                Mencari lokasi...
                            </div>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-bold small text-muted text-uppercase">Tags / Fasilitas</label>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($tags as $tag): ?>
                                <div class="form-check border rounded-pill px-3 py-1 bg-white mb-0 shadow-sm">
                                    <input class="form-check-input" type="checkbox" name="tags[]" value="<?= $tag['id'] ?>" id="tag_<?= $tag['id'] ?>" <?= in_array($tag['id'], $selectedTags) ? 'checked' : '' ?>>
                                    <label class="form-check-label small fw-semibold" for="tag_<?= $tag['id'] ?>">
                                        <?= esc($tag['name']) ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-5 pt-3 border-top d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm fw-bold">Update Data</button>
                <a href="/contributor/dashboard" class="btn btn-light btn-lg rounded-pill px-4 border">Batal</a>
            </div>
        </form>
    </div>
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<script>
    // Initialize Map
    const initialLat = <?= $place['latitude'] ?: -7.0505 ?>;
    const initialLng = <?= $place['longitude'] ?: 110.4395 ?>;
    
    const map = L.map('map').setView([initialLat, initialLng], 15);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker = L.marker([initialLat, initialLng], {draggable: true}).addTo(map);

    // Update inputs when marker is dragged
    marker.on('dragend', function(e) {
        const position = marker.getLatLng();
        document.getElementById('latInput').value = position.lat.toFixed(7);
        document.getElementById('lngInput').value = position.lng.toFixed(7);
    });

    // Update marker when inputs change manually
    function updateMarker() {
        const lat = parseFloat(document.getElementById('latInput').value);
        const lng = parseFloat(document.getElementById('lngInput').value);
        if (!isNaN(lat) && !isNaN(lng)) {
            const newPos = new L.LatLng(lat, lng);
            marker.setLatLng(newPos);
            map.panTo(newPos);
        }
    }

    document.getElementById('latInput').addEventListener('change', updateMarker);
    document.getElementById('lngInput').addEventListener('change', updateMarker);

    // Geocoding Logic
    let geocodeTimeout;
    const addressInput = document.getElementById('addressInput');
    const geocodingStatus = document.getElementById('geocodingStatus');

    addressInput.addEventListener('input', function() {
        clearTimeout(geocodeTimeout);
        geocodingStatus.classList.remove('d-none');
        
        geocodeTimeout = setTimeout(() => {
            const address = this.value;
            if (address.length < 5) {
                geocodingStatus.classList.add('d-none');
                return;
            }

            fetch(`/places/geocode?address=${encodeURIComponent(address)}`)
                .then(response => response.json())
                .then(data => {
                    geocodingStatus.classList.add('d-none');
                    if (data.status === 'success') {
                        const newLat = parseFloat(data.lat);
                        const newLng = parseFloat(data.lon);
                        
                        document.getElementById('latInput').value = newLat.toFixed(7);
                        document.getElementById('lngInput').value = newLng.toFixed(7);
                        
                        const newPos = new L.LatLng(newLat, newLng);
                        marker.setLatLng(newPos);
                        map.flyTo(newPos, 16);
                    }
                })
                .catch(() => {
                    geocodingStatus.classList.add('d-none');
                });
        }, 1500);
    });
</script>

<?= $this->endSection() ?>

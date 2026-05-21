<?= $this->extend('layout/main_layout') ?>

<?= $this->section('content') ?>

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>

<div class="breadcrumb-custom">
    <a href="/contributor/dashboard">Dashboard</a> <span class="separator">/</span> Submit Tempat Baru
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="page-title"><i class="bi bi-plus-circle me-2 text-primary"></i>Daftarkan Tempat Kuliner</h2>
    <a href="/contributor/dashboard" class="btn btn-outline-secondary btn-sm rounded-pill px-3 shadow-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
    </a>
</div>

<div class="card shadow border-0">
    <div class="card-body p-4 p-md-5">
        <form action="/submit-place" method="POST" enctype="multipart/form-data" id="placeForm">
            <?= csrf_field() ?>
            
            <div class="row g-4">
                <!-- Data Utama -->
                <div class="col-lg-7">
                    <h5 class="fw-bold mb-3 border-bottom pb-2 text-dark">Informasi Dasar</h5>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Nama Warung / Resto <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control form-control-lg bg-light border-0 shadow-none" placeholder="Contoh: Nasi Goreng Pak Man" value="<?= old('name') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Kategori <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select bg-light border-0 shadow-none" required>
                            <option value="" disabled selected>Pilih Kategori</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= old('category_id') == $cat['id'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea name="address" id="addressInput" class="form-control bg-light border-0 shadow-none" rows="3" placeholder="Jl. Sirojudin No. XX, Tembalang, Semarang" required><?= old('address') ?></textarea>
                        <small class="text-muted mt-1 d-block"><i class="bi bi-info-circle me-1"></i> Ketik alamat untuk mencari koordinat otomatis atau geser marker di peta.</small>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted text-uppercase">Jam Operasional</label>
                            <input type="text" name="opening_hours" class="form-control bg-light border-0 shadow-none" placeholder="09:00 - 21:00" value="<?= old('opening_hours', '09:00 - 21:00') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted text-uppercase">Rentang Harga</label>
                            <input type="text" name="price_range" class="form-control bg-light border-0 shadow-none" placeholder="Rp 10.000 - Rp 30.000" value="<?= old('price_range', 'Rp 10.000 - Rp 50.000') ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Deskripsi / Keunggulan</label>
                        <textarea name="description" class="form-control bg-light border-0 shadow-none" rows="4" placeholder="Ceritakan apa yang spesial dari tempat ini..."><?= old('description') ?></textarea>
                    </div>
                </div>

                <!-- Foto & Lokasi -->
                <div class="col-lg-5">
                    <h5 class="fw-bold mb-3 border-bottom pb-2 text-dark">Foto & Lokasi Peta</h5>
                    
                    <div id="map" class="rounded-3 shadow-sm mb-4" style="height: 250px; border: 1px solid #dee2e6;"></div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted text-uppercase">Upload Foto (Max 3) <span class="text-danger">*</span></label>
                        <div class="border-2 border-dashed rounded-3 p-4 text-center bg-light position-relative" id="dropZone">
                            <i class="bi bi-images display-6 text-muted mb-2"></i>
                            <p class="small text-muted mb-0">Klik atau seret gambar ke sini</p>
                            <input type="file" name="photos[]" id="photoInput" class="stretched-link opacity-0" multiple accept="image/*" required>
                        </div>
                        <div id="filePreview" class="mt-3 d-flex gap-2 flex-wrap"></div>
                        <div id="photoWarning" class="alert alert-danger py-2 mt-2 d-none small">
                            <i class="bi bi-exclamation-triangle me-1"></i> Maksimal 3 foto diizinkan.
                        </div>
                    </div>

                    <div class="card bg-white border shadow-none mb-3">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3 small text-uppercase">Koordinat Akurat</h6>
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="small text-muted">Latitude</label>
                                    <input type="text" name="latitude" id="latInput" class="form-control form-control-sm bg-light border-0" value="<?= old('latitude', '-7.0505') ?>" required>
                                </div>
                                <div class="col-6">
                                    <label class="small text-muted">Longitude</label>
                                    <input type="text" name="longitude" id="lngInput" class="form-control form-control-sm bg-light border-0" value="<?= old('longitude', '110.4395') ?>" required>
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
                                    <input class="form-check-input" type="checkbox" name="tags[]" value="<?= $tag['id'] ?>" id="tag_<?= $tag['id'] ?>">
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
                <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm fw-bold">Ajukan Tempat</button>
                <a href="/contributor/dashboard" class="btn btn-light btn-lg rounded-pill px-4 border">Batal</a>
            </div>
        </form>
    </div>
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<script>
    // Initialize Map
    const map = L.map('map').setView([-7.0505, 110.4395], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker = L.marker([-7.0505, 110.4395], {draggable: true}).addTo(map);

    marker.on('dragend', function(e) {
        const position = marker.getLatLng();
        document.getElementById('latInput').value = position.lat.toFixed(7);
        document.getElementById('lngInput').value = position.lng.toFixed(7);
    });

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

    // Photo Preview
    const photoInput = document.getElementById('photoInput');
    const previewContainer = document.getElementById('filePreview');
    const warning = document.getElementById('photoWarning');

    photoInput.addEventListener('change', function() {
        previewContainer.innerHTML = '';
        warning.classList.add('d-none');
        const files = Array.from(this.files);
        if (files.length > 3) {
            warning.classList.remove('d-none');
            this.value = '';
            return;
        }
        files.forEach(file => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'img-thumbnail';
                img.style.width = '80px';
                img.style.height = '80px';
                img.style.objectFit = 'cover';
                previewContainer.appendChild(img);
            }
            reader.readAsDataURL(file);
        });
    });
</script>

<?= $this->endSection() ?>

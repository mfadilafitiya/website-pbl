<?= $this->include('admin/layout/header'); ?>

<?= $this->include('admin/layout/sidebar'); ?>

<link rel="stylesheet"
href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div class="main-content">

<form action="<?= base_url('admin/update-sekolah/'.$sekolah['id']) ?>"
method="POST"
enctype="multipart/form-data">

    <div class="page-header">

        <div>

            <h2>Edit Data Sekolah</h2>

            <p>
                Perbarui data sekolah GIS
            </p>

        </div>

        <div class="header-action">

            <a href="<?= base_url('admin/data-sekolah') ?>"
            class="cancel-btn">

                Batal

            </a>

            <button type="submit"
            class="save-btn">

                <i class="fa-solid fa-floppy-disk"></i>

                Update Data

            </button>

        </div>

    </div>

    <div class="form-grid">

        <!-- LEFT -->

        <div class="left-form">

            <div class="card-box">

                <h3>
                    <i class="fa-solid fa-school"></i>
                    Informasi Sekolah
                </h3>

                <div class="form-row">

                    <div class="input-group">

                        <label>Nama Sekolah</label>

                        <input type="text"
                        name="nama_sekolah"
                        value="<?= $sekolah['nama_sekolah']; ?>">

                    </div>

                    <div class="input-group">

                        <label>NPSN</label>

                        <input type="text"
                        name="npsn"
                        value="<?= $sekolah['npsn']; ?>">

                    </div>

                </div>

                <div class="form-row">

                    <div class="input-group">

                        <label>Jenjang</label>

                        <select name="jenjang">

                            <option value="TK"
                            <?= $sekolah['jenjang'] == 'TK' ? 'selected' : ''; ?>>
                                TK
                            </option>

                            <option value="SD"
                            <?= $sekolah['jenjang'] == 'SD' ? 'selected' : ''; ?>>
                                SD
                            </option>

                            <option value="SMP"
                            <?= $sekolah['jenjang'] == 'SMP' ? 'selected' : ''; ?>>
                                SMP
                            </option>

                        </select>

                    </div>

                    <div class="input-group">

                        <label>Kecamatan</label>

                        <select name="kecamatan">

                            <option value="Lintau Buo"
                            <?= $sekolah['kecamatan'] == 'Lintau Buo' ? 'selected' : ''; ?>>
                                Lintau Buo
                            </option>

                            <option value="Padang Ganting"
                            <?= $sekolah['kecamatan'] == 'Padang Ganting' ? 'selected' : ''; ?>>
                                Padang Ganting
                            </option>

                            <option value="Tanjung Emas"
                            <?= $sekolah['kecamatan'] == 'Tanjung Emas' ? 'selected' : ''; ?>>
                                Tanjung Emas
                            </option>

                        </select>

                    </div>

                </div>

                <div class="input-group">

                    <label>Alamat</label>

                    <textarea
                    name="alamat"><?= $sekolah['alamat']; ?></textarea>

                </div>

                <div id="map"></div>

                <div class="form-row">

                    <div class="input-group">

                        <label>Latitude</label>

                        <input type="text"
                        name="latitude"
                        value="<?= $sekolah['latitude']; ?>">

                    </div>

                    <div class="input-group">

                        <label>Longitude</label>

                        <input type="text"
                        name="longitude"
                        value="<?= $sekolah['longitude']; ?>">

                    </div>

                </div>

            </div>

        </div>

        <!-- RIGHT -->

        <div class="right-form">

            <div class="card-box">

                <h3>
                    <i class="fa-solid fa-phone"></i>
                    Kontak
                </h3>

                <div class="input-group">

                    <label>Telepon</label>

                    <input type="text"
                    name="telepon"
                    value="<?= $sekolah['telepon']; ?>">

                </div>

                <div class="input-group">

                    <label>Email</label>

                    <input type="email"
                    name="email"
                    value="<?= $sekolah['email']; ?>">

                </div>

                <div class="input-group">

                    <label>Website</label>

                    <input type="text"
                    name="website"
                    value="<?= $sekolah['website']; ?>">

                </div>

                <div class="input-group">

                    <label>Akreditasi</label>

                    <select name="akreditasi">

                        <option value="A"
                        <?= $sekolah['akreditasi'] == 'A' ? 'selected' : ''; ?>>
                            A
                        </option>

                        <option value="B"
                        <?= $sekolah['akreditasi'] == 'B' ? 'selected' : ''; ?>>
                            B
                        </option>

                        <option value="C"
                        <?= $sekolah['akreditasi'] == 'C' ? 'selected' : ''; ?>>
                            C
                        </option>

                    </select>

                </div>

                <!-- FOTO SEKOLAH -->

                <div class="input-group">

                    <label>Foto Sekolah</label>

                    <input type="file"
                    name="foto"
                    accept="image/*">

                </div>

                <!-- PREVIEW FOTO -->

                <?php if(!empty($sekolah['foto'])): ?>

                <div class="preview-foto">

                    <img src="<?= base_url('uploads/sekolah/'.$sekolah['foto']); ?>">

                </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

</form>

</div>

<style>

body{
    background:#f8fafc;
}

.main-content{
    margin-left:230px;
    padding:30px;
}

.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.page-header h2{
    font-size:28px;
    color:#0f172a;
}

.page-header p{
    color:#64748b;
    margin-top:5px;
}

.header-action{
    display:flex;
    gap:12px;
}

.cancel-btn,
.save-btn{
    height:46px;
    padding:0 20px;
    border-radius:12px;
    display:flex;
    align-items:center;
    gap:10px;
    text-decoration:none;
    font-weight:600;
}

.cancel-btn{
    background:#e2e8f0;
    color:#334155;
}

.save-btn{
    border:none;
    background:#2563eb;
    color:white;
    cursor:pointer;
}

.form-grid{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:20px;
}

.card-box{
    background:white;
    border-radius:20px;
    padding:24px;
    border:1px solid #e2e8f0;
    margin-bottom:20px;
}

.card-box h3{
    margin-bottom:20px;
}

.form-row{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.input-group{
    margin-bottom:20px;
}

.input-group label{
    display:block;
    margin-bottom:10px;
    font-size:14px;
}

.input-group input,
.input-group select,
.input-group textarea{
    width:100%;
    border:1px solid #cbd5e1;
    border-radius:12px;
    padding:14px;
    outline:none;
}

textarea{
    height:100px;
    resize:none;
}

#map{
    width:100%;
    height:300px;
    border-radius:18px;
    margin-bottom:20px;
}

.preview-foto{
    margin-top:15px;
}

.preview-foto img{
    width:100%;
    border-radius:16px;
    border:1px solid #e2e8f0;
}

</style>

<script>

window.onload = function(){

    var lat = <?= $sekolah['latitude']; ?>;
    var lng = <?= $sekolah['longitude']; ?>;

    var map = L.map('map').setView([lat,lng],12);

    L.tileLayer(
        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            attribution:'© OpenStreetMap'
        }
    ).addTo(map);

    var marker = L.marker([lat,lng],{
        draggable:true
    }).addTo(map);

    marker.on('dragend', function(){

        var position = marker.getLatLng();

        document.querySelector('input[name="latitude"]').value =
        position.lat;

        document.querySelector('input[name="longitude"]').value =
        position.lng;

    });

};

</script>

<?= $this->include('admin/layout/footer'); ?>
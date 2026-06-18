<?= $this->include('admin/layout/header'); ?>

<?= $this->include('admin/layout/sidebar'); ?>

<div class="main-content">

<form action="<?= base_url('admin/simpan-sekolah') ?>"
method="POST"
enctype="multipart/form-data">

    <!-- HEADER -->

    <div class="page-header">

        <div>

            <h2>Pendaftaran Institusi Pendidikan</h2>

            <p>
                Tambah data sekolah baru ke sistem GIS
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

                Simpan Data

            </button>

        </div>

    </div>

    <!-- GRID -->

    <div class="form-grid">

        <!-- LEFT -->

        <div class="left-form">

            <!-- INFORMASI -->

            <div class="card-box">

                <h3>

                    <i class="fa-solid fa-circle-info"></i>

                    Informasi Dasar

                </h3>

                <div class="form-row">

                    <div class="input-group">

                        <label>Nama Sekolah</label>

                        <input type="text"
                        name="nama_sekolah"
                        placeholder="Contoh: SDN 01 Lintau Buo"
                        required>

                    </div>

                    <div class="input-group">

                        <label>NPSN</label>

                        <input type="text"
                        name="npsn"
                        placeholder="Masukkan NPSN">

                    </div>

                </div>

                <div class="form-row">

                    <div class="input-group">

                        <label>Jenjang Pendidikan</label>

                        <select name="jenjang">

                            <option value="">
                                Pilih Jenjang
                            </option>

                            <option value="TK">
                                TK
                            </option>

                            <option value="SD">
                                SD
                            </option>

                            <option value="SMP">
                                SMP
                            </option>

                        </select>

                    </div>

                    <div class="input-group">

                        <label>Status Sekolah</label>

                        <div class="status-box">

                            <label class="radio-group">

                                <input type="radio"
                                name="status"
                                value="Negeri"
                                checked>

                                <span>Negeri</span>

                            </label>

                        </div>

                    </div>

                </div>

            </div>

            <!-- LOKASI -->

            <div class="card-box">

                <h3>

                    <i class="fa-solid fa-location-dot"></i>

                    Lokasi & Koordinat

                </h3>

                <div class="form-row">

                    <div class="input-group">

                        <label>Kecamatan</label>

                        <select name="kecamatan">

                            <option value="">
                                Pilih Kecamatan
                            </option>

                            <option value="Lintau Buo">
                                Lintau Buo
                            </option>

                            <option value="Tanjung Emas">
                                Tanjung Emas
                            </option>

                            <option value="Padang Ganting">
                                Padang Ganting
                            </option>

                        </select>

                    </div>

                    <div class="input-group">

                        <label>Kelurahan</label>

                        <input type="text"
                        name="kelurahan"
                        placeholder="Kelurahan">

                    </div>

                </div>

                <div class="input-group">

                    <label>Alamat Lengkap</label>

                    <textarea
                    name="alamat"
                    placeholder="Masukkan alamat lengkap"></textarea>

                </div>

                <!-- MAP -->

                <div id="map"></div>

                <!-- KOORDINAT -->

                <div class="form-row">

                    <div class="input-group">

                        <label>Latitude</label>

                        <input type="text"
                        name="latitude"
                        value="-0.471">

                    </div>

                    <div class="input-group">

                        <label>Longitude</label>

                        <input type="text"
                        name="longitude"
                        value="100.585">

                    </div>

                </div>

            </div>

        </div>

        <!-- RIGHT -->

        <div class="right-form">

            <!-- KONTAK -->

            <div class="card-box">

                <h3>

                    <i class="fa-solid fa-phone"></i>

                    Kontak & Legalitas

                </h3>

                <div class="input-group">

                    <label>Nomor Telepon</label>

                    <input type="text"
                    name="telepon"
                    placeholder="08xxxxxxxxxx">

                </div>

                <div class="input-group">

                    <label>Email Institusi</label>

                    <input type="email"
                    name="email"
                    placeholder="admin@sekolah.sch.id">

                </div>

                <div class="input-group">

                    <label>Website Sekolah</label>

                    <input type="text"
                    name="website"
                    placeholder="https://sekolah.sch.id">

                </div>

                <div class="input-group">

                    <label>Akreditasi</label>

                    <select name="akreditasi">

                        <option value="">
                            Pilih Akreditasi
                        </option>

                        <option value="A">
                            A
                        </option>

                        <option value="B">
                            B
                        </option>

                        <option value="C">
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

            </div>

        </div>

    </div>

</form>

</div>

<!-- LEAFLET -->

<link rel="stylesheet"
href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>

body{
    background:#f8fafc;
    font-family:'Segoe UI', sans-serif;
}

/* MAIN */

.main-content{
    margin-left:230px;
    padding:30px;
}

/* HEADER */

.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.page-header h2{
    font-size:30px;
    color:#0f172a;
}

.page-header p{
    margin-top:6px;
    color:#64748b;
    font-size:14px;
}

.header-action{
    display:flex;
    gap:12px;
}

/* BUTTON */

.cancel-btn{
    height:46px;
    padding:0 20px;
    border:none;
    border-radius:12px;
    background:#e2e8f0;
    color:#0f172a;
    text-decoration:none;

    display:flex;
    align-items:center;
    justify-content:center;
}

.save-btn{
    height:46px;
    padding:0 22px;
    border:none;
    border-radius:12px;
    background:#2563eb;
    color:white;
    font-weight:600;
    cursor:pointer;

    display:flex;
    align-items:center;
    gap:10px;
}

/* GRID */

.form-grid{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:20px;
}

/* CARD */

.card-box{
    background:white;
    border-radius:20px;
    padding:24px;
    border:1px solid #e2e8f0;
    margin-bottom:20px;
}

.card-box h3{
    font-size:18px;
    margin-bottom:22px;
    color:#0f172a;

    display:flex;
    align-items:center;
    gap:10px;
}

/* FORM */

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
    color:#334155;
}

.input-group input,
.input-group select,
.input-group textarea{
    width:100%;
    border:1px solid #dbeafe;
    border-radius:14px;
    padding:14px 16px;
    outline:none;
    font-size:14px;
    background:white;
}

.input-group input:focus,
.input-group select:focus,
.input-group textarea:focus{
    border-color:#2563eb;
}

textarea{
    height:110px;
    resize:none;
}

/* RADIO */

.status-box{
    display:flex;
    gap:20px;
    margin-top:15px;
}

.radio-group{
    display:flex;
    align-items:center;
    gap:8px;
}

/* MAP */

#map{
    width:100%;
    height:300px;
    border-radius:18px;
    margin-bottom:20px;
    overflow:hidden;
}

/* RESPONSIVE */

@media(max-width:1000px){

    .form-grid{
        grid-template-columns:1fr;
    }

}

@media(max-width:800px){

    .main-content{
        margin-left:90px;
        padding:20px;
    }

    .page-header{
        flex-direction:column;
        align-items:flex-start;
        gap:15px;
    }

    .form-row{
        grid-template-columns:1fr;
    }

}

</style>

<script>

window.onload = function(){

    var map = L.map('map').setView(
        [-0.471,100.585],
        12
    );

    L.tileLayer(
        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            attribution:'© OpenStreetMap'
        }
    ).addTo(map);

    var marker = L.marker(
        [-0.471,100.585],
        {
            draggable:true
        }
    ).addTo(map);

    marker.on('dragend', function(){

        var latlng = marker.getLatLng();

        document.querySelector('input[name="latitude"]').value =
        latlng.lat;

        document.querySelector('input[name="longitude"]').value =
        latlng.lng;

    });

};

</script>

<?= $this->include('admin/layout/footer'); ?>
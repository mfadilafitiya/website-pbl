<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
    Detail Sekolah
</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>

<link rel="stylesheet"
href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#f5f7fb;
    color:#0f172a;
}

a{
    text-decoration:none;
}

.container{
    width:88%;
    margin:auto;
}

/* NAVBAR */

.navbar{
    width:100%;
    height:72px;
    background:white;
    border-bottom:1px solid #e5e7eb;
    position:fixed;
    top:0;
    z-index:999;
}

.nav-content{
    height:72px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    font-size:22px;
    font-weight:700;
    color:#2563eb;
}

/* MENU */

.menu{
    display:flex;
    align-items:center;
    gap:28px;
}

.menu a{
    color:#475569;
    font-size:14px;
    font-weight:500;
    position:relative;
    padding-bottom:8px;
    transition:0.3s;
}

.menu a:hover{
    color:#2563eb;
}

/* ACTIVE */

.menu .active{
    color:#2563eb;
    font-weight:600;
}

.menu .active::after{
    content:'';
    position:absolute;
    left:0;
    bottom:0;
    width:100%;
    height:2px;
    background:#2563eb;
    border-radius:20px;
}

/* BUTTON */

.login-btn{
    background:#2563eb;
    color:white;
    padding:11px 18px;
    border-radius:12px;
    font-size:13px;
    font-weight:600;
}

/* HERO */

.hero{
    margin-top:72px;
    height:320px;
    position:relative;
    overflow:hidden;
}


.hero img{
    width:100%;
    height:100%;
    object-fit:cover;
    filter:brightness(0.85);
}


.hero-overlay{
    position:absolute;
    inset:0;
    background:linear-gradient(
        rgba(0,0,0,0.2),
        rgba(0,0,0,0.7)
    );
}

.hero-content{
    position:absolute;
    bottom:35px;
    left:6%;
    color:white;
}

.hero-content h1{
    font-size:42px;
    margin:14px 0;
}

.hero-content p{
    color:#e2e8f0;
}

/* BADGE */

.badges{
    display:flex;
    gap:10px;
}

.badge{
    padding:7px 14px;
    border-radius:30px;
    font-size:12px;
    font-weight:600;
}

.green{
    background:#dcfce7;
    color:#16a34a;
}

.blue{
    background:#dbeafe;
    color:#2563eb;
}

/* CONTENT */

.content{
    width:88%;
    margin:auto;
    padding:35px 0 70px;
}

/* BUTTON TOP */

.top-action{
    display:flex;
    justify-content:space-between;
    margin-bottom:24px;
}

.back-btn,
.map-btn{
    padding:12px 18px;
    border-radius:12px;
    font-size:14px;
    font-weight:600;
}

.back-btn{
    background:white;
    border:1px solid #dbeafe;
    color:#2563eb;
}

.map-btn{
    background:#2563eb;
    color:white;
}

/* GRID */

.detail-grid{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:22px;
}

/* CARD */

.card{
    background:white;
    border-radius:24px;
    border:1px solid #e2e8f0;
    padding:24px;
    margin-bottom:22px;
}

.card-title{
    font-size:18px;
    margin-bottom:22px;
}

/* INFO */

.info-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:22px;
}

.info-item small{
    color:#94a3b8;
    display:block;
    margin-bottom:6px;
}

.info-item h4{
    font-size:15px;
}

/* MAP */

#map{
    width:100%;
    height:350px;
    border-radius:18px;
}

/* CONTACT */

.contact-item{
    display:flex;
    gap:14px;
    margin-bottom:20px;
}

.contact-icon{
    width:42px;
    height:42px;
    border-radius:12px;
    background:#eff6ff;
    color:#2563eb;
    display:flex;
    justify-content:center;
    align-items:center;
}

.contact-item h5{
    margin-bottom:5px;
}

.contact-item p{
    color:#64748b;
    font-size:14px;
}

/* RESPONSIVE */

@media(max-width:900px){

    .detail-grid{
        grid-template-columns:1fr;
    }

    .hero-content h1{
        font-size:30px;
    }

}

</style>

</head>

<body>

<!-- NAVBAR -->

<div class="navbar">

    <div class="container nav-content">

        <div class="logo">
            GeoSchool GIS
        </div>

        <div class="menu">

            <a href="<?= base_url('/pengunjung') ?>">
                Home
            </a>

            <a href="<?= base_url('/peta-pengunjung') ?>">
                Peta
            </a>

            <a href="<?= base_url('/data-sekolah-publik') ?>"
            class="active">

                Data Sekolah

            </a>

        </div>

        <a href="<?= base_url('/') ?>"
        class="login-btn">

            Kembali

        </a>

    </div>

</div>

<!-- HERO -->


<div class="hero">

    <?php if($sekolah['foto'] != null): ?>

        <img src="<?= base_url('uploads/sekolah/'.$sekolah['foto']); ?>">

    <?php else: ?>

        <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=1200&auto=format&fit=crop">

    <?php endif; ?>



    <div class="hero-overlay"></div>

    <div class="hero-content">

        <div class="badges">

            <div class="badge green">
                <?= $sekolah['status']; ?>
            </div>

            <div class="badge blue">
                Akreditasi <?= $sekolah['akreditasi']; ?>
            </div>

        </div>

        <h1>
            <?= $sekolah['nama_sekolah']; ?>
        </h1>

        <p>
            NPSN:
            <?= $sekolah['npsn']; ?>

            •

            Kecamatan
            <?= $sekolah['kecamatan']; ?>
        </p>

    </div>

</div>

<!-- CONTENT -->

<div class="content">

    <div class="top-action">

        <a href="<?= base_url('/data-sekolah-publik') ?>"
        class="back-btn">

            ← Kembali

        </a>

        <a href="<?= base_url('/peta-pengunjung') ?>"
        class="map-btn">

            <i class="fa-solid fa-map-location-dot"></i>

            Lihat Peta

        </a>

    </div>

    <div class="detail-grid">

        <!-- LEFT -->

        <div>

            <div class="card">

                <h3 class="card-title">
                    Identitas Sekolah
                </h3>

                <div class="info-grid">

                    <div class="info-item">

                        <small>NPSN</small>

                        <h4>
                            <?= $sekolah['npsn']; ?>
                        </h4>

                    </div>

                    <div class="info-item">

                        <small>Jenjang</small>

                        <h4>
                            <?= $sekolah['jenjang']; ?>
                        </h4>

                    </div>

                    <div class="info-item">

                        <small>Status</small>

                        <h4>
                            <?= $sekolah['status']; ?>
                        </h4>

                    </div>

                    <div class="info-item">

                        <small>Akreditasi</small>

                        <h4>
                            <?= $sekolah['akreditasi']; ?>
                        </h4>

                    </div>

                    <div class="info-item">

                        <small>Alamat</small>

                        <h4>
                            <?= $sekolah['alamat']; ?>
                        </h4>

                    </div>

                </div>

            </div>

            <!-- MAP -->

            <div class="card">

                <h3 class="card-title">
                    Lokasi Geografis
                </h3>

                <div id="map"></div>

            </div>

        </div>

        <!-- RIGHT -->

        <div>

            <div class="card">

                <h3 class="card-title">
                    Kontak & Media
                </h3>

                <div class="contact-item">

                    <div class="contact-icon">

                        <i class="fa-solid fa-phone"></i>

                    </div>

                    <div>

                        <h5>Telepon</h5>

                        <p>
                            <?= $sekolah['telepon']; ?>
                        </p>

                    </div>

                </div>

                <div class="contact-item">

                    <div class="contact-icon">

                        <i class="fa-solid fa-envelope"></i>

                    </div>

                    <div>

                        <h5>Email</h5>

                        <p>
                            <?= $sekolah['email']; ?>
                        </p>

                    </div>

                </div>

                <div class="contact-item">

                    <div class="contact-icon">

                        <i class="fa-solid fa-globe"></i>

                    </div>

                    <div>

                        <h5>Website</h5>

                        <p>
                            <?= $sekolah['website']; ?>
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>

var map = L.map('map').setView([
    <?= $sekolah['latitude']; ?>,
    <?= $sekolah['longitude']; ?>
],15);

L.tileLayer(
'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
{
    attribution:'OpenStreetMap'
}
).addTo(map);

L.marker([
    <?= $sekolah['latitude']; ?>,
    <?= $sekolah['longitude']; ?>
]).addTo(map);

</script>

</body>
</html>
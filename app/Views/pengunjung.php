<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
    GeoSchool GIS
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
    transition:0.3s;
}

.login-btn:hover{
    background:#1d4ed8;
}

/* HERO */

.hero{
    padding-top:140px;
    padding-bottom:80px;
}

.hero-content{
    text-align:center;
}

.hero-badge{
    display:inline-block;
    background:#dbeafe;
    color:#2563eb;
    padding:8px 16px;
    border-radius:40px;
    font-size:13px;
    font-weight:600;
    margin-bottom:25px;
}

.hero h1{
    font-size:52px;
    line-height:1.2;
    margin-bottom:20px;
}

.hero h1 span{
    color:#2563eb;
}

.hero p{
    max-width:700px;
    margin:auto;
    color:#64748b;
    line-height:1.8;
    font-size:15px;
}

.explore-btn{
    display:inline-flex;
    align-items:center;
    gap:10px;
    margin-top:30px;
    background:#2563eb;
    color:white;
    padding:14px 24px;
    border-radius:14px;
    font-weight:600;
}

/* FEATURE */

.feature-box{
    margin-top:70px;
    display:grid;
    grid-template-columns:1.2fr 1fr;
    gap:22px;
}

.feature-card{
    background:white;
    border-radius:24px;
    overflow:hidden;
    border:1px solid #e2e8f0;
}

.feature-card img{
    width:100%;
    height:280px;
    object-fit:cover;
}

.feature-content{
    padding:22px;
}

.feature-content h3{
    margin-bottom:12px;
    font-size:26px;
}

.feature-content p{
    color:#64748b;
    line-height:1.8;
    margin-bottom:20px;
}

.feature-link{
    color:#2563eb;
    font-weight:600;
}

/* STATS */

.stats-box{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:18px;
}

.stat-card{
    background:white;
    border-radius:20px;
    padding:24px;
    border:1px solid #e2e8f0;
}

.stat-card h2{
    font-size:42px;
    color:#2563eb;
    margin-bottom:10px;
}

.stat-card p{
    color:#64748b;
}

/* MAP */

.map-section{
    padding:90px 0;
}

.section-header{
    margin-bottom:28px;
}

.section-header h2{
    font-size:36px;
    margin-bottom:10px;
}

.section-header p{
    color:#64748b;
}

.map-wrapper{
    background:white;
    border-radius:28px;
    padding:18px;
    border:1px solid #e2e8f0;
}

#map{
    width:100%;
    height:600px;
    border-radius:20px;
}

/* ABOUT */

.about{
    padding-bottom:100px;
}

.about-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:55px;
    align-items:center;
}

.about-image img{
    width:100%;
    border-radius:28px;
    box-shadow:0 20px 45px rgba(0,0,0,0.08);
}

.about-text small{
    color:#16a34a;
    font-weight:600;
}

.about-text h2{
    font-size:38px;
    margin:15px 0;
}

.about-text p{
    color:#64748b;
    line-height:1.9;
    margin-bottom:30px;
}

.about-item{
    display:flex;
    gap:16px;
    margin-bottom:20px;
}

.about-item i{
    width:45px;
    height:45px;
    background:#dbeafe;
    color:#2563eb;
    border-radius:12px;
    display:flex;
    justify-content:center;
    align-items:center;
}

.about-item h4{
    margin-bottom:6px;
}

.about-item p{
    margin:0;
    font-size:14px;
}

/* FOOTER */

footer{
    background:white;
    border-top:1px solid #e5e7eb;
    padding:35px 0;
}

.footer-content{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.footer-logo{
    color:#2563eb;
    font-size:22px;
    font-weight:700;
}

.footer-text{
    color:#64748b;
    margin-top:8px;
    font-size:14px;
}

/* RESPONSIVE */

@media(max-width:900px){

    .feature-box,
    .about-grid{
        grid-template-columns:1fr;
    }

    .stats-box{
        grid-template-columns:1fr;
    }

    .hero h1{
        font-size:38px;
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

            <!-- HOME -->

            <a href="<?= base_url('/pengunjung') ?>"
            class="<?= uri_string() == 'pengunjung' ? 'active' : '' ?>">

                Home

            </a>

            <!-- PETA -->

            <a href="<?= base_url('/peta-pengunjung') ?>"
            class="<?= uri_string() == 'peta-pengunjung' ? 'active' : '' ?>">

                Peta

            </a>

            <!-- DATA SEKOLAH -->

<a href="<?= base_url('/data-sekolah-publik') ?>"
            class="<?= uri_string() == 'data-sekolah-publik' ? 'active' : '' ?>">
            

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

<section class="hero"
id="home">

    <div class="container hero-content">

        <div class="hero-badge">
            Pemerintah Kabupaten Tanah Datar
        </div>

        <h1>

            Selamat Datang di
            <span>GeoSchool GIS</span>
            Tanah Datar

        </h1>

        <p>

            Sistem Informasi Geografis untuk pemetaan infrastruktur pendidikan
            yang transparan dan realtime berdasarkan data sekolah resmi.

        </p>

        <a href="<?= base_url('/peta-pengunjung') ?>"
        class="explore-btn">

            Eksplorasi Peta

            <i class="fa-solid fa-arrow-right"></i>

        </a>

        <!-- FEATURE -->

        <div class="feature-box">

            <div class="feature-card">

                <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=1200&auto=format&fit=crop">

                <div class="feature-content">

                    <h3>
                        Eksplorasi Peta
                    </h3>

                    <p>

                        Jelajahi seluruh persebaran sekolah berbasis GIS
                        secara realtime langsung dari database admin.

                    </p>

                    <a href="<?= base_url('/peta-pengunjung') ?>"
                    class="feature-link">

                        Buka Map Sekarang →

                    </a>

                </div>

            </div>

            <!-- STATS -->

            <div class="stats-box">

                <div class="stat-card">

                    <h2>

                        <?= count($sekolah); ?>

                    </h2>

                    <p>
                        Total Sekolah
                    </p>

                </div>

                <div class="stat-card">

                    <h2>

                        <?= count(array_filter($sekolah,function($s){

                            return $s['akreditasi'] == 'A';

                        })); ?>

                    </h2>

                    <p>
                        Akreditasi A
                    </p>

                </div>

                <div class="stat-card">

                    <h2>

                        <?= count(array_filter($sekolah,function($s){

                            return $s['jenjang'] == 'SD';

                        })); ?>

                    </h2>

                    <p>
                        Total SD
                    </p>

                </div>

                <div class="stat-card">

                    <h2>

                        <?= count(array_filter($sekolah,function($s){

                            return $s['jenjang'] == 'SMP';

                        })); ?>

                    </h2>

                    <p>
                        Total SMP
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>
<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
    Peta Sekolah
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
    overflow:hidden;
    background:#f8fafc;
}

/* NAVBAR */

.navbar{
    width:100%;
    height:72px;
    background:white;
    border-bottom:1px solid #e5e7eb;
    position:fixed;
    top:0;
    z-index:9999;
}

.nav-content{
    width:92%;
    margin:auto;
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
    text-decoration:none;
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

.back-btn{
    background:#2563eb;
    color:white;
    padding:11px 18px;
    border-radius:12px;
    font-size:13px;
    font-weight:600;
    text-decoration:none;
    transition:0.3s;
}

.back-btn:hover{
    background:#1d4ed8;
}

/* MAP */

#map{
    width:100%;
    height:100vh;
}

/* SIDEBAR */

.map-sidebar{
    position:absolute;
    top:95px;
    left:20px;
    width:320px;
    z-index:1000;
}

.sidebar-card{
    background:white;
    border-radius:22px;
    padding:20px;
    margin-bottom:18px;
    box-shadow:0 10px 35px rgba(0,0,0,0.08);
    border:1px solid #e2e8f0;
}

/* SEARCH */

.search-box{
    width:100%;
    height:54px;
    border:1px solid #e2e8f0;
    border-radius:16px;
    display:flex;
    align-items:center;
    padding:0 16px;
}

.search-box i{
    color:#94a3b8;
}

.search-box input{
    width:100%;
    border:none;
    outline:none;
    margin-left:12px;
    font-size:14px;
}

/* FILTER */

.filter-title{
    font-size:14px;
    font-weight:700;
    margin-bottom:18px;
    color:#0f172a;
}

.filter-item{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:14px;
}

.filter-item label{
    display:flex;
    align-items:center;
    gap:10px;
    font-size:14px;
    color:#334155;
}

.badge{
    background:#eff6ff;
    color:#2563eb;
    padding:5px 11px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
}

/* STATS */

.stats-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:12px;
}

.stat-box{
    background:#f8fafc;
    border-radius:16px;
    padding:18px;
    border:1px solid #e2e8f0;
}

.stat-box h3{
    color:#2563eb;
    font-size:28px;
    margin-bottom:6px;
}

.stat-box p{
    color:#64748b;
    font-size:13px;
}

/* LEGEND */

.legend-box{
    position:absolute;
    left:20px;
    bottom:20px;
    z-index:1000;
    background:white;
    border-radius:20px;
    padding:18px;
    width:180px;
    box-shadow:0 10px 35px rgba(0,0,0,0.08);
    border:1px solid #e2e8f0;
}

.legend-box h4{
    margin-bottom:14px;
    color:#0f172a;
}

.legend-item{
    display:flex;
    align-items:center;
    gap:12px;
    margin-bottom:12px;
    font-size:13px;
    color:#475569;
}

.dot{
    width:12px;
    height:12px;
    border-radius:50%;
}

.blue{
    background:#2563eb;
}

.green{
    background:#16a34a;
}

.red{
    background:#dc2626;
}

/* RESPONSIVE */

@media(max-width:900px){

    .map-sidebar{
        width:90%;
        left:5%;
    }

    .menu{
        display:none;
    }

}

</style>

</head>

<body>

<!-- NAVBAR -->

<div class="navbar">

    <div class="nav-content">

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

        <a href="<?= base_url('/pengunjung') ?>"
        class="back-btn">

            Kembali

        </a>

    </div>

</div>

<!-- SIDEBAR -->

<div class="map-sidebar">

    <!-- SEARCH -->

    <div class="sidebar-card">

        <div class="search-box">

            <i class="fa-solid fa-magnifying-glass"></i>

            <input type="text"
            id="searchSekolah"
            placeholder="Cari Sekolah...">

        </div>

    </div>

    <!-- FILTER -->

    <div class="sidebar-card">

        <div class="filter-title">

            FILTER JENJANG

        </div>

        <!-- TK -->

        <div class="filter-item">

            <label>

                <input type="checkbox"
                class="filterJenjang"
                value="TK"
                checked>

                TK

            </label>

            <span class="badge">

                <?= count(array_filter($sekolah,function($s){

                    return $s['jenjang'] == 'TK';

                })); ?>

            </span>

        </div>

        <!-- SD -->

        <div class="filter-item">

            <label>

                <input type="checkbox"
                class="filterJenjang"
                value="SD"
                checked>

                SD

            </label>

            <span class="badge">

                <?= count(array_filter($sekolah,function($s){

                    return $s['jenjang'] == 'SD';

                })); ?>

            </span>

        </div>

        <!-- SMP -->

        <div class="filter-item">

            <label>

                <input type="checkbox"
                class="filterJenjang"
                value="SMP"
                checked>

                SMP

            </label>

            <span class="badge">

                <?= count(array_filter($sekolah,function($s){

                    return $s['jenjang'] == 'SMP';

                })); ?>

            </span>

        </div>

    </div>

    <!-- STATS -->

    <div class="sidebar-card">

        <div class="filter-title">

            RINGKASAN DATA

        </div>

        <div class="stats-grid">

            <div class="stat-box">

                <h3>

                    <?= count($sekolah); ?>

                </h3>

                <p>Total Sekolah</p>

            </div>

            <div class="stat-box">

                <h3>

                    <?= count(array_filter($sekolah,function($s){

                        return $s['akreditasi'] == 'A';

                    })); ?>

                </h3>

                <p>Akreditasi A</p>

            </div>

        </div>

    </div>

</div>

<!-- LEGEND -->

<div class="legend-box">

    <h4>Legenda Peta</h4>

    <div class="legend-item">

        <div class="dot green"></div>

        TK

    </div>

    <div class="legend-item">

        <div class="dot blue"></div>

        SD

    </div>

    <div class="legend-item">

        <div class="dot red"></div>

        SMP

    </div>

</div>

<!-- MAP -->

<div id="map"></div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>

var map = L.map('map').setView(
    [-0.471,100.585],
    11
);

L.tileLayer(
    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
    {
        attribution:'OpenStreetMap'
    }
).addTo(map);

var markers = [];

<?php foreach($sekolah as $s): ?>

<?php

    $color = 'blue';

    if($s['jenjang'] == 'TK'){
        $color = 'green';
    }

    if($s['jenjang'] == 'SMP'){
        $color = 'red';
    }

?>

var icon<?= $s['id']; ?> = L.icon({

    iconUrl:
    'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-<?= $color; ?>.png',

    shadowUrl:
    'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',

    iconSize:[25,41],

    iconAnchor:[12,41]

});

var marker = L.marker([
    <?= $s['latitude']; ?>,
    <?= $s['longitude']; ?>
],{
    icon:icon<?= $s['id']; ?>
})

.addTo(map)

.bindPopup(`

    <div style="width:230px;">

        <h3 style="
            color:#2563eb;
            margin-bottom:10px;
        ">

            <?= $s['nama_sekolah']; ?>

        </h3>

        <p style="
            font-size:13px;
            color:#64748b;
            margin-bottom:8px;
        ">

            <?= $s['alamat']; ?>

        </p>

        <p style="
            font-size:13px;
            margin-bottom:8px;
        ">

            <b>Kecamatan:</b>
            <?= $s['kecamatan']; ?>

        </p>

        <p style="
            font-size:13px;
            margin-bottom:8px;
        ">

            <b>Jenjang:</b>
            <?= $s['jenjang']; ?>

        </p>

        <?php if($s['website'] != ''): ?>

        <a href="<?= $s['website']; ?>"
        target="_blank"
        style="
            display:block;
            margin-top:10px;
            background:#2563eb;
            color:white;
            text-align:center;
            padding:10px;
            border-radius:12px;
            text-decoration:none;
            font-size:13px;
        ">

            Website Sekolah

        </a>

        <?php endif; ?>

    </div>

`);

marker.jenjang = "<?= $s['jenjang']; ?>";

marker.nama = "<?= strtolower($s['nama_sekolah']); ?>";

markers.push(marker);

<?php endforeach; ?>

// FILTER

function updateFilter(){

    var aktif = [];

    document.querySelectorAll('.filterJenjang:checked')
    .forEach(function(el){

        aktif.push(el.value);

    });

    var keyword = document
    .getElementById('searchSekolah')
    .value
    .toLowerCase();

    markers.forEach(function(marker){

        var cocokJenjang =
        aktif.includes(marker.jenjang);

        var cocokNama =
        marker.nama.includes(keyword);

        if(cocokJenjang && cocokNama){

            marker.addTo(map);

        }else{

            map.removeLayer(marker);

        }

    });

}

document
.querySelectorAll('.filterJenjang')
.forEach(function(el){

    el.addEventListener(
        'change',
        updateFilter
    );

});

document
.getElementById('searchSekolah')
.addEventListener(
    'keyup',
    updateFilter
);

</script>

</body>
</html>
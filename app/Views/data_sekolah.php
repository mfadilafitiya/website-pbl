<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
    Data Sekolah
</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>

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

/* CONTAINER */

.page-container{
    padding-top:130px;
    padding-bottom:80px;
}

/* HEADER */

.page-header{
    margin-bottom:35px;
}

.page-header h1{
    font-size:42px;
    margin-bottom:14px;
}

.page-header p{
    color:#64748b;
    line-height:1.8;
    max-width:750px;
}

/* STATS */

.stats-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:18px;
    margin-bottom:30px;
}

.stat-card{
    background:white;
    border:1px solid #e2e8f0;
    border-radius:24px;
    padding:24px;
}

.stat-card h2{
    font-size:38px;
    color:#2563eb;
    margin-bottom:8px;
}

.stat-card p{
    color:#64748b;
    font-size:14px;
}

/* FILTER */

.filter-box{
    background:white;
    border:1px solid #e2e8f0;
    border-radius:22px;
    padding:18px;
    display:flex;
    gap:14px;
    margin-bottom:28px;
}

.search-box{
    flex:1;
    height:54px;
    border:1px solid #e2e8f0;
    border-radius:14px;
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

.filter-box select{
    width:200px;
    border:1px solid #e2e8f0;
    border-radius:14px;
    padding:0 14px;
    outline:none;
}

/* TABLE */

.table-wrapper{
    background:white;
    border:1px solid #e2e8f0;
    border-radius:24px;
    overflow:hidden;
}

table{
    width:100%;
    border-collapse:collapse;
}

table thead{
    background:#f8fafc;
}

table th{
    padding:18px;
    text-align:left;
    color:#64748b;
    font-size:13px;
}

table td{
    padding:20px 18px;
    border-top:1px solid #f1f5f9;
    font-size:14px;
}

/* SCHOOL */

.school-name{
    display:flex;
    flex-direction:column;
}

.school-name strong{
    margin-bottom:5px;
}

.school-name small{
    color:#94a3b8;
    font-size:12px;
}

/* BADGE */

.badge{
    padding:6px 14px;
    border-radius:30px;
    font-size:12px;
    font-weight:600;
}

.tk{
    background:#dcfce7;
    color:#16a34a;
}

.sd{
    background:#dbeafe;
    color:#2563eb;
}

.smp{
    background:#fee2e2;
    color:#dc2626;
}

/* STATUS */

.status{
    display:flex;
    align-items:center;
    gap:8px;
    color:#16a34a;
    font-size:13px;
}

.status-dot{
    width:8px;
    height:8px;
    border-radius:50%;
    background:#16a34a;
}

/* BUTTON */

.action-btn{
    display:flex;
    gap:10px;
}

.action-btn a{
    width:36px;
    height:36px;
    border-radius:12px;
    display:flex;
    justify-content:center;
    align-items:center;
}

.view-btn{
    background:#eff6ff;
    color:#2563eb;
}

.map-btn{
    background:#dcfce7;
    color:#16a34a;
}

/* FOOTER */

.table-footer{
    padding:18px 22px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-top:1px solid #f1f5f9;
}

.table-footer p{
    color:#64748b;
    font-size:13px;
}

@media(max-width:1000px){

    .stats-grid{
        grid-template-columns:repeat(2,1fr);
    }

}

@media(max-width:700px){

    .stats-grid{
        grid-template-columns:1fr;
    }

    .filter-box{
        flex-direction:column;
    }

    .filter-box select{
        width:100%;
        height:54px;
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

<!-- CONTENT -->

<div class="container page-container">

    <!-- HEADER -->

    <div class="page-header">

        <h1>
            Direktori Sekolah
        </h1>

        <p>
            Akses data lengkap satuan pendidikan
            tingkat TK, SD dan SMP berdasarkan
            data realtime dari sistem GeoSchool GIS.
        </p>

    </div>

    <!-- STATS -->

    <div class="stats-grid">

        <div class="stat-card">

            <h2>
                <?= count($sekolah); ?>
            </h2>

            <p>Total Sekolah</p>

        </div>

        <div class="stat-card">

            <h2>

                <?= count(array_filter($sekolah,function($s){

                    return $s['jenjang'] == 'TK';

                })); ?>

            </h2>

            <p>Total TK</p>

        </div>

        <div class="stat-card">

            <h2>

                <?= count(array_filter($sekolah,function($s){

                    return $s['jenjang'] == 'SD';

                })); ?>

            </h2>

            <p>Total SD</p>

        </div>

        <div class="stat-card">

            <h2>

                <?= count(array_filter($sekolah,function($s){

                    return $s['jenjang'] == 'SMP';

                })); ?>

            </h2>

            <p>Total SMP</p>



        </div>

    </div>

    <!-- FILTER -->

<!-- FILTER -->

<div class="filter-box">

    <div class="search-box">

        <i class="fa-solid fa-magnifying-glass"></i>

        <input type="text"
        id="searchInput"
        placeholder="Cari nama sekolah atau NPSN...">

    </div>

    <!-- FILTER JENJANG -->

    <select id="filterJenjang">

        <option value="">
            Semua Jenjang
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

    <!-- FILTER KECAMATAN -->

    <select id="filterKecamatan">

        <option value="">
            Semua Kecamatan
        </option>

        <option value="Lintau Buo">
            Lintau Buo
        </option>


        <option value="Padang Ganting">
            Padang Ganting
        </option>

        <option value="Tanjung Emas">
            Tanjung Emas
        </option>

    </select>

</div>

    <!-- TABLE -->

    <div class="table-wrapper">

        <table>

            <thead>

                <tr>

                    <th>NAMA SEKOLAH</th>

                    <th>NPSN</th>

                    <th>KECAMATAN</th>

                    <th>JENJANG</th>

                    <th>STATUS</th>

                    <th>AKSI</th>

                </tr>

            </thead>

            <tbody>

            <?php foreach($sekolah as $s): ?>

                <tr class="schoolRow"
                data-nama="<?= strtolower($s['nama_sekolah']); ?>"
                data-npsn="<?= strtolower($s['npsn']); ?>"
                data-jenjang="<?= $s['jenjang']; ?>"
                data-kecamatan="<?= $s['kecamatan']; ?>">

                    <td>

                        <div class="school-name">

                            <strong>
                                <?= $s['nama_sekolah']; ?>
                            </strong>

                            <small>
                                <?= $s['alamat']; ?>
                            </small>

                        </div>

                    </td>

                    <td><?= $s['npsn']; ?></td>

                    <td><?= $s['kecamatan']; ?></td>

                    <td>

                        <span class="badge <?= strtolower($s['jenjang']); ?>">

                            <?= $s['jenjang']; ?>

                        </span>

                    </td>

                    <td>

                        <div class="status">

                            <div class="status-dot"></div>

                            Aktif

                        </div>

                    </td>

                    <td>

                        <div class="action-btn">

                            <a href="<?= base_url('/detail-sekolah/'.$s['id']) ?>"
                            class="view-btn">

                                <i class="fa-solid fa-eye"></i>

                            </a>

                            <a href="<?= base_url('/peta-pengunjung') ?>"
                            class="map-btn">

                                <i class="fa-solid fa-map-location-dot"></i>

                            </a>

                        </div>

                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

        <div class="table-footer">

            <p>

                Total:
                <?= count($sekolah); ?>

                sekolah

            </p>

        </div>

    </div>

</div>

<script>

var searchInput =
document.getElementById('searchInput');

var filterJenjang =
document.getElementById('filterJenjang');

var filterKecamatan =
document.getElementById('filterKecamatan');

function filterTable(){

    var keyword =
    searchInput.value.toLowerCase();

    var jenjang =
    filterJenjang.value;

    var kecamatan =
    filterKecamatan.value;

    var rows =
    document.querySelectorAll('.schoolRow');

    rows.forEach(function(row){

        var nama =
        row.dataset.nama;

        var npsn =
        row.dataset.npsn;

        var dataJenjang =
        row.dataset.jenjang;

        var dataKecamatan =
        row.dataset.kecamatan;

        var cocokSearch =
        nama.includes(keyword) ||
        npsn.includes(keyword);

        var cocokJenjang =
        jenjang == '' ||
        dataJenjang == jenjang;

        var cocokKecamatan =
        kecamatan == '' ||
        dataKecamatan == kecamatan;

        if(
            cocokSearch &&
            cocokJenjang &&
            cocokKecamatan
        ){

            row.style.display='';

        }else{

            row.style.display='none';

        }

    });

}

searchInput.addEventListener(
    'keyup',
    filterTable
);

filterJenjang.addEventListener(
    'change',
    filterTable
);

filterKecamatan.addEventListener(
    'change',
    filterTable
);

</script>

</body>
</html>
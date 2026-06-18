<?= $this->include('admin/layout/header'); ?>

<?= $this->include('admin/layout/sidebar'); ?>

<div class="main-content">

<div class="dashboard-container">

    <!-- HEADER -->

    <div class="dashboard-header">

        <div>

            <h2>Dashboard Statistik</h2>

            <p>
                Ikhtisar penyebaran data sekolah regional hari ini.
            </p>

        </div>

    </div>

    <!-- CARDS -->

    <div class="stats-cards">

        <!-- CARD -->

        <div class="stat-card">

            <div class="card-top">

                <div class="card-icon blue-icon">
                    <i class="fa-solid fa-school"></i>
                </div>



            </div>

            <h5>TOTAL SEKOLAH</h5>

            <h1><?= count($sekolah); ?></h1>

            <p>Data terverifikasi sistem</p>

        </div>

        <!-- CARD -->

        <div class="stat-card">

            <div class="card-top">

                <div class="card-icon purple-icon">
                    <i class="fa-solid fa-cube"></i>
                </div>



            </div>

            <h5>TOTAL TK</h5>

            <h1>

                <?= count(array_filter($sekolah,function($s){

                    return $s['jenjang'] == 'TK';

                })); ?>

                </h1>

            <p>Negeri</p>

        </div>

        <!-- CARD -->

        <div class="stat-card">

            <div class="card-top">

                <div class="card-icon gray-icon">
                    <i class="fa-solid fa-building-columns"></i>
                </div>



            </div>

            <h5>TOTAL SD</h5>

            <h1>

                <?= count(array_filter($sekolah,function($s){

                    return $s['jenjang'] == 'SD';

                })); ?>

                </h1>

            <p>Negeri</p>

        </div>

        <!-- CARD -->

        <div class="stat-card">

            <div class="card-top">

                <div class="card-icon green-icon">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>



            </div>

            <h5>TOTAL SMP</h5>

           <h1>

                <?= count(array_filter($sekolah,function($s){

                    return $s['jenjang'] == 'SMP';

                })); ?>

                </h1>

            <p>Negeri</p>

        </div>

    </div>

    <!-- ANALISIS -->

    <div class="analysis-section">

        <div class="section-header">

            <h3>Analisis Wilayah</h3>

        </div>

        <!-- ITEM -->

        <div class="progress-item">

            <div class="progress-title">

                <div>

                    <h4>Kecamatan Tanjung Emas</h4>

                    <p>Kepadatan fasilitas sangat tinggi</p>

                </div>

                <span>92%</span>

            </div>

            <div class="progress-bar-bg">

                <div class="progress-fill" style="width:92%"></div>

            </div>

        </div>

        <!-- ITEM -->

        <div class="progress-item">

            <div class="progress-title">

                <div>

                    <h4>Kecamatan Lintau Buo</h4>

                    <p>Aksesibilitas baik</p>

                </div>

                <span>78%</span>

            </div>

            <div class="progress-bar-bg">

                <div class="progress-fill" style="width:78%"></div>

            </div>

        </div>

        <!-- ITEM -->

        <div class="progress-item">

            <div class="progress-title">

                <div>

                    <h4>Kecamatan Padang Ganting</h4>

                    <p>Memerlukan pembaruan GIS</p>

                </div>

                <span>64%</span>

            </div>

            <div class="progress-bar-bg">

                <div class="progress-fill" style="width:64%"></div>

            </div>

        </div>

    </div>

    <!-- TABLE -->

    <div class="table-section">

        <div class="table-header">

            <h3>Pembaruan Data Terakhir</h3>

            <a href="#">
                Lihat Semua
            </a>

        </div>

        <table>

            <thead>

                <tr>

                    <th>NAMA SEKOLAH</th>

                    <th>KECAMATAN</th>

                    <th>KOORDINAT TERAKHIR</th>

                    <th>STATUS</th>

                    <th>WAKTU UPDATE</th>

                    <th>AKSI</th>

                </tr>

            </thead>

            <tbody>

<?php foreach($sekolah as $s): ?>

<tr>

    <td>

        <?= $s['nama_sekolah']; ?>

    </td>

    <td>

        <?= $s['kecamatan']; ?>

    </td>

    <td>

        <?= $s['latitude']; ?>,
        <?= $s['longitude']; ?>

    </td>

    <td>

        <span class="badge green-badge">

            Aktif

        </span>

    </td>

    <td>

        Baru Ditambahkan

    </td>

    <td>

        <i class="fa-regular fa-circle-check"></i>

    </td>

</tr>

<?php endforeach; ?>

</tbody>

        </table>

    </div>

</div>

</div>

<style>

.main-content{
    margin-left:230px;
    background:#f8fafc;
    min-height:100vh;
}

.dashboard-container{
    padding:25px;
}

/* HEADER */

.dashboard-header{
    margin-bottom:25px;
}

.dashboard-header h2{
    font-size:30px;
    color:#0f172a;
    margin-bottom:8px;
}

.dashboard-header p{
    color:#64748b;
    font-size:14px;
}

/* CARDS */

.stats-cards{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
}

.stat-card{
    background:white;
    border-radius:20px;
    border:1px solid #e5e7eb;
    padding:22px;
}

.card-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:18px;
}

.card-icon{
    width:48px;
    height:48px;
    border-radius:14px;
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
}

.blue-icon{
    background:#2563eb;
}

.green-icon{
    background:#22c55e;
}

.gray-icon{
    background:#64748b;
}

.purple-icon{
    background:#a855f7;
}

.status{
    padding:5px 12px;
    border-radius:30px;
    font-size:12px;
    font-weight:600;
}

.green{
    background:#dcfce7;
    color:#16a34a;
}

.gray{
    background:#e5e7eb;
    color:#475569;
}

.stat-card h5{
    font-size:12px;
    color:#64748b;
    margin-bottom:10px;
}

.stat-card h1{
    font-size:36px;
    color:#0f172a;
}

.stat-card p{
    margin-top:10px;
    color:#94a3b8;
    font-size:13px;
}

/* ANALYSIS */

.analysis-section{
    background:white;
    border:1px solid #e5e7eb;
    border-radius:20px;
    padding:25px;
    margin-top:25px;
}

.section-header{
    margin-bottom:25px;
}

.progress-item{
    margin-bottom:28px;
}

.progress-title{
    display:flex;
    justify-content:space-between;
    margin-bottom:10px;
}

.progress-title h4{
    font-size:14px;
    color:#0f172a;
}

.progress-title p{
    font-size:12px;
    color:#94a3b8;
}

.progress-title span{
    font-size:13px;
    font-weight:600;
    color:#2563eb;
}

.progress-bar-bg{
    width:100%;
    height:10px;
    background:#e2e8f0;
    border-radius:20px;
    overflow:hidden;
}

.progress-fill{
    height:100%;
    background:#0f4c9c;
    border-radius:20px;
}

/* TABLE */

.table-section{
    background:white;
    border-radius:20px;
    border:1px solid #e5e7eb;
    margin-top:25px;
    overflow:hidden;
}

.table-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:22px;
}

.table-header h3{
    font-size:18px;
}

.table-header a{
    color:#2563eb;
    text-decoration:none;
    font-size:14px;
}

table{
    width:100%;
    border-collapse:collapse;
}

table thead{
    background:#f8fafc;
}

table th{
    padding:16px;
    text-align:left;
    font-size:12px;
    color:#64748b;
}

table td{
    padding:18px 16px;
    border-top:1px solid #f1f5f9;
    font-size:14px;
}

.badge{
    padding:6px 12px;
    border-radius:30px;
    font-size:12px;
}

.green-badge{
    background:#dcfce7;
    color:#16a34a;
}

.blue-badge{
    background:#dbeafe;
    color:#2563eb;
}

/* RESPONSIVE */

@media(max-width:1100px){

    .stats-cards{
        grid-template-columns:repeat(2,1fr);
    }

}

@media(max-width:700px){

    .stats-cards{
        grid-template-columns:1fr;
    }

    .main-content{
        margin-left:0;
    }

}

</style>

<?= $this->include('admin/layout/footer'); ?>
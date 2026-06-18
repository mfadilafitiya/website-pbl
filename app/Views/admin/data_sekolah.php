<?= $this->include('admin/layout/header'); ?>

<?= $this->include('admin/layout/sidebar'); ?>

<div class="main-content">

    <!-- HEADER -->

    <div class="page-header">

        <div>

            <h2>Data Sekolah</h2>

            <p>
                Inventarisasi seluruh Taman Kanak-Kanak, Sekolah Dasar dan Menengah di Kecamatan Padang Ganting, Lintau Buo & Tanjung Emas.
            </p>

        </div>

        <a href="<?= base_url('admin/tambah-sekolah') ?>" 
        class="add-btn">

            <i class="fa-solid fa-plus"></i>

            Tambah Sekolah 

        </a>

    </div>

    <!-- STATISTIK -->

    <div class="stats-grid">

        <div class="stat-card">

            <h5>Total Sekolah</h5>

            <h2><?= count($sekolah); ?></h2>

        </div>

        <div class="stat-card">

            <h5>Taman Kanak-Kanak (TK)</h5>

            <h2 class="green">

                <?= count(array_filter($sekolah, function($s){
                    return $s['jenjang'] == 'TK';
                })); ?>

            </h2>

        </div>

        <div class="stat-card">

            <h5>Sekolah Dasar (SD)</h5>

            <h2 class="blue">

                <?= count(array_filter($sekolah, function($s){
                    return $s['jenjang'] == 'SD';
                })); ?>

            </h2>

        </div>

        <div class="stat-card">

            <h5>Sekolah Menengah Pertama (SMP)</h5>

            <h2 class="orange">

                <?= count(array_filter($sekolah, function($s){
                    return $s['jenjang'] == 'SMP';
                })); ?>

            </h2>

        </div>

    </div>

    <!-- SEARCH -->

    <div class="table-top">

        <div class="search-box">

            <i class="fa-solid fa-magnifying-glass"></i>

            <input type="text"
            placeholder="Cari nama sekolah atau kecamatan...">

        </div>

    </div>

    <!-- TABLE -->

    <div class="table-container">

        <table>

            <thead>

                <tr>

                    <th>NAMA SEKOLAH</th>

                    <th>KECAMATAN</th>

                    <th>TINGKAT</th>

                    <th>ALAMAT</th>

                    <th>KOORDINAT</th>

                    <th>WEBSITE</th>

                    <th>AKSI</th>

                </tr>

            </thead>

            <tbody>

            <?php if(count($sekolah) > 0): ?>

                <?php foreach($sekolah as $s): ?>

                <tr>

                    <td>

                        <div class="school-name">

                            <strong>
                                <?= $s['nama_sekolah']; ?>
                            </strong>

                            <small>
                                NPSN: <?= $s['npsn']; ?>
                            </small>

                        </div>

                    </td>

                    <td>

                        <?= $s['kecamatan']; ?>

                    </td>

                    <td>

                        <?php if($s['jenjang'] == 'TK'): ?>

                            <span class="badge orange-badge">
                                TK
                            </span>

                        <?php elseif($s['jenjang'] == 'SD'): ?>

                            <span class="badge green-badge">
                                SD
                            </span>

                        <?php else: ?>

                            <span class="badge blue-badge">
                                SMP
                            </span>

                        <?php endif; ?>

                    </td>

                    <td>

                        <?= $s['alamat']; ?>

                    </td>

                    <td>

                        <?= $s['latitude']; ?>,
                        <?= $s['longitude']; ?>

                    </td>

                    <td>

                        <?php if($s['website'] != ''): ?>

                            <a href="<?= $s['website']; ?>"
                            target="_blank"
                            class="website-link">

                                Kunjungi

                            </a>

                        <?php else: ?>

                            -

                        <?php endif; ?>

                    </td>

                    <td>

                        <div class="action-btn">

                            <a href="<?= base_url('admin/edit-sekolah/'.$s['id']); ?>" 
                                class="edit-btn">

                                    <i class="fa-solid fa-pen"></i>

                                </a>

                           <a href="<?= base_url('admin/hapus-sekolah/'.$s['id']); ?>" 
                                class="delete-btn"
                                onclick="return confirm('Yakin ingin menghapus data sekolah ini?')">

                                    <i class="fa-solid fa-trash"></i>

                                </a>

                        </div>

                    </td>

                </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>

                    <td colspan="7"
                    class="empty-data">

                        Belum ada data sekolah

                    </td>

                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<style>

body{
    background:#f8fafc;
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
    margin-top:5px;
    color:#64748b;
    font-size:14px;
}

/* BUTTON TAMBAH */

.add-btn{
    height:48px;
    padding:0 22px;
    border-radius:14px;
    background:#2563eb;
    color:white;
    font-weight:600;
    text-decoration:none;

    display:flex;
    align-items:center;
    gap:10px;

    transition:0.3s;
}

.add-btn:hover{
    background:#1d4ed8;
}

/* STATS */

.stats-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:18px;
    margin-bottom:25px;
}

.stat-card{
    background:white;
    border-radius:18px;
    padding:22px;
    border:1px solid #e2e8f0;
    transition:0.3s;
}

.stat-card:hover{
    transform:translateY(-4px);
}

.stat-card h5{
    color:#64748b;
    margin-bottom:12px;
    font-size:13px;
}

.stat-card h2{
    font-size:34px;
}

.green{
    color:#16a34a;
}

.blue{
    color:#2563eb;
}

.orange{
    color:#ea580c;
}

/* SEARCH */

.table-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.search-box{
    width:340px;
    height:50px;
    background:white;
    border-radius:14px;
    display:flex;
    align-items:center;
    padding:0 18px;
    border:1px solid #e2e8f0;
}

.search-box i{
    color:#94a3b8;
    margin-right:10px;
}

.search-box input{
    border:none;
    outline:none;
    width:100%;
    font-size:14px;
}

/* TABLE */

.table-container{
    background:white;
    border-radius:20px;
    border:1px solid #e2e8f0;
    overflow:hidden;
    box-shadow:0 8px 25px rgba(0,0,0,0.04);
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#f8fafc;
    padding:18px;
    text-align:left;
    color:#64748b;
    font-size:13px;
}

table td{
    padding:18px;
    border-bottom:1px solid #f1f5f9;
    font-size:14px;
}

table tbody tr:hover{
    background:#f8fafc;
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
}

/* BADGE */

.badge{
    padding:6px 14px;
    border-radius:30px;
    font-size:12px;
    font-weight:600;
}

.green-badge{
    background:#dcfce7;
    color:#16a34a;
}

.blue-badge{
    background:#dbeafe;
    color:#2563eb;
}

.orange-badge{
    background:#ffedd5;
    color:#ea580c;
}

/* BUTTON */

.action-btn{
    display:flex;
    gap:10px;
}

.edit-btn,
.delete-btn{
    width:38px;
    height:38px;
    border-radius:10px;

    display:flex;
    justify-content:center;
    align-items:center;

    text-decoration:none;
    transition:0.3s;
}

.edit-btn{
    background:#eff6ff;
    color:#2563eb;
}

.edit-btn:hover{
    background:#dbeafe;
}

.delete-btn{
    background:#fee2e2;
    color:#dc2626;
}

.delete-btn:hover{
    background:#fecaca;
}

/* WEBSITE */

.website-link{
    color:#2563eb;
    text-decoration:none;
    font-weight:600;
}

/* EMPTY */

.empty-data{
    text-align:center;
    padding:30px;
    color:#94a3b8;
}

/* RESPONSIVE */

@media(max-width:1100px){

    .stats-grid{
        grid-template-columns:repeat(2,1fr);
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

    .stats-grid{
        grid-template-columns:1fr;
    }

    .search-box{
        width:100%;
    }

}

</style>

<?= $this->include('admin/layout/footer'); ?>
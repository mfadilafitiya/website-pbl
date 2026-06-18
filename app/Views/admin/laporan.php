<?= $this->include('admin/layout/header'); ?>

<?= $this->include('admin/layout/sidebar'); ?>

<div class="main-content">

<div class="report-container">

    <!-- HEADER -->

    <div class="report-header">

        <div>

            <h2>Pusat Laporan</h2>

            <p>
                Generate dan export rekapitulasi fasilitas pendidikan
            </p>

        </div>

    </div>

    <!-- FILTER -->

    <form method="GET"
    action="<?= base_url('admin/laporan'); ?>">

        <div class="filter-box">

            <!-- TINGKAT -->

            <select name="tingkat"
            onchange="this.form.submit()">

                <option value="">
                    Semua Tingkat
                </option>

                <option value="TK"
                <?= ($tingkat == 'TK') ? 'selected' : ''; ?>>

                    TK

                </option>

                <option value="SD"
                <?= ($tingkat == 'SD') ? 'selected' : ''; ?>>

                    SD

                </option>

                <option value="SMP"
                <?= ($tingkat == 'SMP') ? 'selected' : ''; ?>>

                    SMP

                </option>

            </select>

            <!-- KECAMATAN -->

            <select name="kecamatan"
            onchange="this.form.submit()">

                <option value="">
                    Semua Kecamatan
                </option>

                <option value="Lintau Buo"
                <?= ($kecamatan == 'Lintau Buo') ? 'selected' : ''; ?>>

                    Lintau Buo

                </option>

                <option value="Padang Ganting"
                <?= ($kecamatan == 'Padang Ganting') ? 'selected' : ''; ?>>

                    Padang Ganting

                </option>

                <option value="Tanjung Emas"
                <?= ($kecamatan == 'Tanjung Emas') ? 'selected' : ''; ?>>

                    Tanjung Emas

                </option>

            </select>

        </div>

    </form>

    <!-- ACTION BUTTON -->

    <div class="action-box">

        <button onclick="printReport()"
        class="print-btn">

            <i class="fa-solid fa-print"></i>

            Cetak Laporan

        </button>

    </div>

    <!-- REPORT PAPER -->

    <div class="paper">

        <!-- TOP -->

        <div class="paper-top">

            <div>

                <h3>
                    DINAS PENDIDIKAN
                </h3>

                <p>
                    Kabupaten Tanah Datar
                </p>

            </div>

            <div class="date-report">

                <?= date('d M Y'); ?>

            </div>

        </div>

        <!-- TITLE -->

        <div class="report-title">

            <h2>
                REKAPITULASI DATA SATUAN PENDIDIKAN
            </h2>

            <p>
                Berdasarkan data sistem GIS Pendidikan
            </p>

        </div>

        <!-- STATS -->

        <div class="stats-grid">

            <div class="stat-item">

                <h5>Total Sekolah</h5>

                <h2><?= count($sekolah); ?></h2>

            </div>

            <div class="stat-item">

                <h5>Total TK</h5>

                <h2>

                <?= count(array_filter($sekolah,function($s){

                    return $s['jenjang'] == 'TK';

                })); ?>

                </h2>

            </div>

            <div class="stat-item">

                <h5>Total SD</h5>

                <h2>

                <?= count(array_filter($sekolah,function($s){

                    return $s['jenjang'] == 'SD';

                })); ?>

                </h2>

            </div>

            <div class="stat-item">

                <h5>Total SMP</h5>

                <h2>

                <?= count(array_filter($sekolah,function($s){

                    return $s['jenjang'] == 'SMP';

                })); ?>

                </h2>

            </div>

        </div>

        <!-- TABLE -->

        <div class="table-box">

            <table>

                <thead>

                    <tr>

                        <th>Nama Sekolah</th>

                        <th>Kecamatan</th>

                        <th>Jenjang</th>

                        <th>Alamat</th>

                        <th>Akreditasi</th>

                    </tr>

                </thead>

                <tbody>

                <?php if(count($sekolah) > 0): ?>

                    <?php foreach($sekolah as $s): ?>

                    <tr>

                        <td>
                            <?= $s['nama_sekolah']; ?>
                        </td>

                        <td>
                            <?= $s['kecamatan']; ?>
                        </td>

                        <td>
                            <?= $s['jenjang']; ?>
                        </td>

                        <td>
                            <?= $s['alamat']; ?>
                        </td>

                        <td>
                            <?= $s['akreditasi']; ?>
                        </td>

                    </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="5"
                        class="empty-data">

                            Tidak ada data sekolah

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

        <!-- FOOTER -->

        <div class="report-footer">

            <div></div>

            <div class="ttd">

                <p>
                    Kepala Dinas Pendidikan
                </p>

                <h4>
                    Dr. Andi Hidayat, M.Pd
                </h4>

            </div>

        </div>

    </div>

</div>

</div>

<style>

body{
    background:#f8fafc;
}

.main-content{
    margin-left:230px;
    padding:25px;
}

.report-header{
    margin-bottom:20px;
}

.report-header h2{
    font-size:30px;
    color:#0f172a;
}

.report-header p{
    color:#64748b;
    margin-top:6px;
}

/* FILTER */

.filter-box{
    display:flex;
    gap:15px;
    background:white;
    padding:20px;
    border-radius:18px;
    border:1px solid #e2e8f0;
    margin-bottom:20px;
}

.filter-box select{
    width:250px;
    height:48px;
    border:1px solid #dbeafe;
    border-radius:12px;
    padding:0 15px;
    outline:none;
    background:white;
    font-size:14px;
}

/* ACTION */

.action-box{
    display:flex;
    justify-content:flex-end;
    margin-bottom:20px;
}

.print-btn{
    height:48px;
    padding:0 22px;
    border:none;
    border-radius:14px;
    background:#2563eb;
    color:white;
    font-weight:600;
    cursor:pointer;
    display:flex;
    align-items:center;
    gap:10px;
    transition:0.3s;
}

.print-btn:hover{
    background:#1d4ed8;
}

/* PAPER */

.paper{
    background:white;
    width:850px;
    margin:auto;
    padding:40px;
    border-radius:18px;
    border:1px solid #e2e8f0;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
}

.paper-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:2px solid #2563eb;
    padding-bottom:20px;
    margin-bottom:30px;
}

.paper-top h3{
    color:#2563eb;
}

.date-report{
    color:#64748b;
    font-size:14px;
}

.report-title{
    text-align:center;
    margin-bottom:30px;
}

.report-title h2{
    font-size:24px;
    color:#0f172a;
}

.report-title p{
    color:#64748b;
    margin-top:8px;
}

/* STATS */

.stats-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:15px;
    margin-bottom:30px;
}

.stat-item{
    background:#f8fafc;
    border:1px solid #e2e8f0;
    border-radius:14px;
    padding:18px;
}

.stat-item h5{
    color:#64748b;
    margin-bottom:10px;
    font-size:13px;
}

.stat-item h2{
    color:#2563eb;
}

/* TABLE */

.table-box{
    margin-bottom:40px;
    overflow:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#2563eb;
    color:white;
    padding:14px;
    font-size:13px;
    text-align:left;
}

table td{
    padding:14px;
    border-bottom:1px solid #e2e8f0;
    font-size:14px;
}

table tbody tr:hover{
    background:#f8fafc;
}

.empty-data{
    text-align:center;
    color:#94a3b8;
    padding:25px;
}

/* FOOTER */

.report-footer{
    display:flex;
    justify-content:space-between;
    margin-top:50px;
}

.ttd{
    text-align:center;
}

.ttd h4{
    margin-top:70px;
    border-top:1px solid #0f172a;
    padding-top:8px;
}

/* PRINT */

@media print{

    .sidebar,
    .filter-box,
    .report-header,
    .action-box,
    .topbar,
    .navbar{
        display:none !important;
    }

    .main-content{
        margin:0;
        padding:0;
    }

    .paper{
        width:100%;
        border:none;
        box-shadow:none;
    }

    body{
        background:white;
    }

}

/* RESPONSIVE */

@media(max-width:1000px){

    .paper{
        width:100%;
    }

    .stats-grid{
        grid-template-columns:repeat(2,1fr);
    }

}

@media(max-width:700px){

    .main-content{
        margin-left:90px;
        padding:15px;
    }

    .stats-grid{
        grid-template-columns:1fr;
    }

    .filter-box{
        flex-direction:column;
    }

    .filter-box select{
        width:100%;
    }

}

</style>

<script>

function printReport(){

    window.print();

}

</script>

<?= $this->include('admin/layout/footer'); ?>
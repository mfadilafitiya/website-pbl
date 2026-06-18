<?= $this->include('admin/layout/header'); ?>

<?= $this->include('admin/layout/sidebar'); ?>

<!-- LEAFLET -->

<link rel="stylesheet"
href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div class="map-page">

    <!-- TOPBAR -->

    <div class="map-topbar">

        <div class="search-box">

            <i class="fa-solid fa-magnifying-glass"></i>

            <input type="text"
            placeholder="Cari sekolah atau koordinat...">

        </div>

        <div class="filter-box">

            <select>

                <option value="">
                    Semua Kecamatan
                </option>

                <option value="Lintau Buo">
                    Lintau Buo
                </option>

                <option value="Lintau Buo Utara">
                    Lintau Buo Utara
                </option>

                <option value="Padang Ganting">
                    Padang Ganting
                </option>

            </select>

            <select>

                <option value="">
                    TK, SD & SMP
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

            <button>

                Terapkan

            </button>

        </div>

    </div>

    <!-- MAP -->

    <div id="map"></div>

    <!-- LEGEND -->

    <div class="legend-box">

        <h4>Legenda</h4>

        <div class="legend-item">

            <div>

                <span class="dot blue"></span>

                SD

            </div>

            <span>
                <?= count(array_filter($sekolah, fn($s) => $s['jenjang'] == 'SD')); ?>
            </span>

        </div>

        <div class="legend-item">

            <div>

                <span class="dot green"></span>

                SMP

            </div>

            <span>
                <?= count(array_filter($sekolah, fn($s) => $s['jenjang'] == 'SMP')); ?>
            </span>

        </div>

        <div class="legend-item">

            <div>

                <span class="dot gray"></span>

                TK

            </div>

            <span>
                <?= count(array_filter($sekolah, fn($s) => $s['jenjang'] == 'TK')); ?>
            </span>

        </div>

    </div>

</div>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    background:#f8fafc;
    overflow:hidden;
}

/* PAGE */

.map-page{
    margin-left:230px;
    width:calc(100% - 230px);
    height:100vh;
    position:relative;
}

/* MAP */

#map{
    width:100%;
    height:100vh;
    z-index:1;
}

/* TOPBAR */

.map-topbar{
    position:absolute;
    top:20px;
    left:20px;
    right:20px;
    z-index:1000;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

/* SEARCH */

.search-box{
    width:340px;
    height:52px;
    background:white;
    border-radius:16px;
    display:flex;
    align-items:center;
    padding:0 18px;
    box-shadow:0 10px 25px rgba(0,0,0,0.12);
}

.search-box i{
    margin-right:12px;
    color:#94a3b8;
}

.search-box input{
    width:100%;
    border:none;
    outline:none;
    font-size:14px;
}

/* FILTER */

.filter-box{
    display:flex;
    gap:12px;
}

.filter-box select{
    height:48px;
    border:none;
    border-radius:14px;
    padding:0 14px;
    background:white;
    box-shadow:0 10px 25px rgba(0,0,0,0.12);
    outline:none;
}

.filter-box button{
    border:none;
    padding:0 22px;
    border-radius:14px;
    background:#2563eb;
    color:white;
    font-weight:600;
    cursor:pointer;
}

/* LEGEND */

.legend-box{
    position:absolute;
    bottom:20px;
    left:20px;
    width:180px;
    background:white;
    padding:18px;
    border-radius:16px;
    z-index:1000;
    box-shadow:0 10px 25px rgba(0,0,0,0.12);
}

.legend-box h4{
    margin-bottom:15px;
    font-size:14px;
    color:#0f172a;
}

.legend-item{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:12px;
    font-size:13px;
    color:#475569;
}

.legend-item div{
    display:flex;
    align-items:center;
    gap:10px;
}

/* DOT */

.dot{
    width:10px;
    height:10px;
    border-radius:50%;
}

.blue{
    background:#2563eb;
}

.green{
    background:#16a34a;
}

.gray{
    background:#64748b;
}

/* POPUP */

.school-popup h3{
    color:#2563eb;
    margin-bottom:8px;
    font-size:18px;
}

.school-popup p{
    font-size:13px;
    color:#64748b;
    margin-bottom:14px;
    line-height:1.5;
}

.popup-btn{
    width:100%;
    height:40px;
    border:none;
    border-radius:12px;
    background:#dcfce7;
    color:#16a34a;
    font-weight:600;
    cursor:pointer;
}

/* RESPONSIVE */

@media(max-width:900px){

    .map-page{
        margin-left:90px;
        width:calc(100% - 90px);
    }

    .map-topbar{
        flex-direction:column;
        align-items:flex-start;
        gap:12px;
    }

    .search-box{
        width:100%;
    }

    .filter-box{
        width:100%;
        flex-wrap:wrap;
    }

}

</style>

<script>

document.addEventListener('DOMContentLoaded', function(){

    // MAP

    var map = L.map('map').setView(
        [-0.471, 100.585],
        11
    );

    // TILE

    L.tileLayer(
        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            attribution:'© OpenStreetMap'
        }
    ).addTo(map);

    // DATA SEKOLAH DARI DATABASE

    <?php foreach($sekolah as $s): ?>

        L.marker([
            <?= $s['latitude']; ?>,
            <?= $s['longitude']; ?>
        ])

        .addTo(map)

        .bindPopup(`

            <div class="school-popup">

                <h3>
                    <?= $s['nama_sekolah']; ?>
                </h3>

                <p>

                    <?= $s['alamat']; ?>

                    <br><br>

                    Kecamatan:
                    <?= $s['kecamatan']; ?>

                    <br>

                    Jenjang:
                    <?= $s['jenjang']; ?>

                </p>

                <button class="popup-btn">

                    <?= $s['jenjang']; ?>

                </button>

            </div>

        `);

    <?php endforeach; ?>

});

</script>

<?= $this->include('admin/layout/footer'); ?>
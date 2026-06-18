<div class="sidebar">

    <!-- TOP -->

    <div>

        <!-- HEADER -->

        <div class="sidebar-header">

            <div class="logo">
                GeoSchool GIS
            </div>

            <div class="subtitle">
                Admin GIS Portal
            </div>

        </div>

        <!-- PROFILE ADMIN -->

        <div class="sidebar-profile">

            <?php if(isset($user['foto']) && $user['foto'] != null): ?>

                <img src="<?= base_url('uploads/admin/'.$user['foto']); ?>">

            <?php else: ?>

                <img src="https://i.pravatar.cc/100">

            <?php endif; ?>

            <div>

                <h4><?= $user['nama'] ?? 'Admin GIS'; ?></h4>

                <p>
                    Administrator
                </p>

            </div>

        </div>

        <!-- MENU -->

        <div class="menu">

            <!-- DASHBOARD -->

            <a href="<?= base_url('admin/dashboard') ?>"
            class="<?= uri_string() == 'admin/dashboard' ? 'active' : '' ?>">

                <i class="fa-solid fa-chart-pie"></i>

                <span>Dashboard</span>

            </a>

            <!-- PETA -->

            <a href="<?= base_url('admin/peta') ?>"
            class="<?= uri_string() == 'admin/peta' ? 'active' : '' ?>">

                <i class="fa-solid fa-map-location-dot"></i>

                <span>Peta Sekolah</span>

            </a>

            <!-- DATA SEKOLAH -->

            <a href="<?= base_url('admin/data-sekolah') ?>"
            class="<?= uri_string() == 'admin/data-sekolah' ? 'active' : '' ?>">

                <i class="fa-solid fa-school"></i>

                <span>Data Sekolah</span>

            </a>

            <!-- LAPORAN -->

            <a href="<?= base_url('admin/laporan') ?>"
            class="<?= uri_string() == 'admin/laporan' ? 'active' : '' ?>">

                <i class="fa-solid fa-file-lines"></i>

                <span>Laporan</span>

            </a>

        </div>

    </div>

    <!-- BOTTOM -->

    <div class="bottom-menu">

        <!-- PENGATURAN -->

        <a href="<?= base_url('admin/pengaturan') ?>"
        class="<?= uri_string() == 'admin/pengaturan' ? 'active' : '' ?>">

            <i class="fa-solid fa-gear"></i>

            <span>Pengaturan</span>

        </a>

        <!-- LOGOUT -->

        <a href="<?= base_url('admin/logout') ?>">

            <i class="fa-solid fa-right-from-bracket"></i>

            <span>Logout</span>

        </a>

    </div>

</div>

<style>

.sidebar{
    width:230px;
    height:100vh;
    background:white;
    border-right:1px solid #e5e7eb;
    position:fixed;
    left:0;
    top:0;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
    z-index:2000;
}

/* HEADER */

.sidebar-header{
    padding:28px 22px 20px;
}

.logo{
    font-size:28px;
    font-weight:700;
    color:#2563eb;
    margin-bottom:5px;
    line-height:1.2;
}

.subtitle{
    font-size:13px;
    color:#64748b;
}

/* PROFILE */

.sidebar-profile{
    margin:0 14px 20px;
    padding:14px;
    border-radius:18px;
    background:#f8fafc;
    border:1px solid #e2e8f0;

    display:flex;
    align-items:center;
    gap:12px;
}

.sidebar-profile img{
    width:48px;
    height:48px;
    border-radius:50%;
    object-fit:cover;
    border:2px solid #dbeafe;
}

.sidebar-profile h4{
    font-size:14px;
    color:#0f172a;
    margin-bottom:3px;
}

.sidebar-profile p{
    font-size:12px;
    color:#64748b;
}

/* MENU */

.menu{
    display:flex;
    flex-direction:column;
    gap:6px;
    padding:0 12px;
}

.menu a{
    height:50px;
    border-radius:14px;
    display:flex;
    align-items:center;
    gap:14px;
    padding:0 18px;
    text-decoration:none;
    color:#475569;
    font-size:14px;
    font-weight:500;
    transition:0.3s;
}

.menu a i{
    width:18px;
    font-size:15px;
}

.menu a:hover{
    background:#eff6ff;
    color:#2563eb;
}

/* ACTIVE */

.menu .active,
.bottom-menu .active{
    background:#eff6ff;
    color:#2563eb;
    font-weight:600;
}

/* BOTTOM */

.bottom-menu{
    padding:18px 12px;
    border-top:1px solid #f1f5f9;
    display:flex;
    flex-direction:column;
    gap:6px;
}

.bottom-menu a{
    height:48px;
    border-radius:14px;
    display:flex;
    align-items:center;
    gap:14px;
    padding:0 18px;
    text-decoration:none;
    color:#475569;
    font-size:14px;
    transition:0.3s;
}

.bottom-menu a:hover{
    background:#eff6ff;
    color:#2563eb;
}

/* RESPONSIVE */

@media(max-width:900px){

    .sidebar{
        width:90px;
    }

    .logo,
    .subtitle,
    .menu a span,
    .bottom-menu a span,
    .sidebar-profile div{
        display:none;
    }

    .sidebar-profile{
        justify-content:center;
        padding:10px;
    }

    .sidebar-profile img{
        width:42px;
        height:42px;
    }

    .menu a,
    .bottom-menu a{
        justify-content:center;
    }

    .menu a i,
    .bottom-menu a i{
        margin:0;
        font-size:18px;
    }

}

</style>
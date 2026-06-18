<?= $this->include('admin/layout/header'); ?>
<?= $this->include('admin/layout/sidebar'); ?>

<div class="main-content">

    <div class="setting-container">

        <div class="setting-header">

            <h2>Pengaturan Sistem</h2>

        </div>

        <form action="<?= base_url('admin/update-profile') ?>"
        method="POST"
        enctype="multipart/form-data">

            <div class="setting-card">

                <!-- FOTO -->

                <div class="profile-section">

                    <?php if($user['foto'] != null): ?>

                        <img src="<?= base_url('uploads/admin/'.$user['foto']); ?>">

                    <?php else: ?>

                        <img src="https://i.pravatar.cc/150">

                    <?php endif; ?>

                    <h4><?= $user['nama']; ?></h4>

                    <p>Administrator GIS</p>

                    <input type="file"
                    name="foto">

                </div>

                <!-- FORM -->

                <div class="form-section">

                    <div class="input-row">

                        <div class="input-group">

                            <label>Nama Lengkap</label>

                            <input type="text"
                            name="nama"
                            value="<?= $user['nama']; ?>">

                        </div>

                        <div class="input-group">

                            <label>Email</label>

                            <input type="email"
                            name="email"
                            value="<?= $user['email']; ?>">

                        </div>

                    </div>

                    <div class="input-group">

                        <label>Password Baru</label>

                        <input type="password"
                        name="password"
                        placeholder="Kosongkan jika tidak diubah">

                    </div>

                    <div class="btn-area">

                        <button type="submit"
                        class="save-btn">

                            Simpan

                        </button>

                    </div>

                </div>

            </div>

        </form>

    </div>

</div>

<style>

body{
    background:#f8fafc;
}

.main-content{
    margin-left:230px;
    padding:30px;
}

.setting-container{
    max-width:1100px;
}

.setting-header{
    margin-bottom:25px;
}

.setting-header h2{
    font-size:28px;
    color:#0f172a;
}

.setting-card{
    background:white;
    border-radius:24px;
    padding:30px;
    border:1px solid #e2e8f0;
    display:grid;
    grid-template-columns:280px 1fr;
    gap:40px;
}

/* PROFILE */

.profile-section{
    text-align:center;
}

.profile-section img{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
    margin-bottom:15px;
    border:5px solid #eff6ff;
}

.profile-section h4{
    font-size:18px;
    margin-bottom:6px;
}

.profile-section p{
    color:#64748b;
    margin-bottom:20px;
    font-size:14px;
}

.profile-section input{
    width:100%;
}

/* FORM */

.input-row{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.input-group{
    margin-bottom:22px;
}

.input-group label{
    display:block;
    margin-bottom:10px;
    color:#334155;
    font-size:14px;
}

.input-group input{
    width:100%;
    height:52px;
    border:1px solid #dbeafe;
    border-radius:14px;
    padding:0 16px;
    outline:none;
    transition:0.3s;
}

.input-group input:focus{
    border-color:#2563eb;
}

/* BUTTON */

.btn-area{
    margin-top:10px;
}

.save-btn{
    height:50px;
    padding:0 26px;
    border:none;
    border-radius:14px;
    background:#2563eb;
    color:white;
    font-weight:600;
    cursor:pointer;
}

.save-btn:hover{
    background:#1d4ed8;
}

/* RESPONSIVE */

@media(max-width:900px){

    .main-content{
        margin-left:90px;
        padding:20px;
    }

    .setting-card{
        grid-template-columns:1fr;
    }

    .input-row{
        grid-template-columns:1fr;
    }

}

</style>

<?= $this->include('admin/layout/footer'); ?>
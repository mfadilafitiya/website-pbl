<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Login Admin</title>

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI', sans-serif;
        }

        body{
            background:#f8fafc;
            min-height:100vh;
            display:flex;
            flex-direction:column;
            overflow:hidden;
        }

        a{
            text-decoration:none;
        }

        /* NAVBAR */

        .navbar{
            width:100%;
            height:55px;
            background:white;
            border-bottom:1px solid #e5e7eb;
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:0 25px;
            position:relative;
            z-index:10;
        }

        .logo{
            font-size:18px;
            font-weight:700;
            color:#2563eb;
        }

        .menu a{
            color:#64748b;
            font-size:12px;
        }

        /* MAIN */

        .main{
            flex:1;
            display:flex;
            justify-content:center;
            align-items:center;
            position:relative;
            overflow:hidden;
        }

        /* BACKGROUND LINE */

        .bg-line{
            position:absolute;
            width:1200px;
            height:400px;
            border:1px solid #e2e8f0;
            border-radius:50%;
            top:-120px;
            left:-250px;
            transform:rotate(5deg);
        }

        .bg-line2{
            position:absolute;
            width:1300px;
            height:500px;
            border:1px solid #edf2f7;
            border-radius:50%;
            top:-180px;
            left:-320px;
            transform:rotate(4deg);
        }

        /* LOGIN CARD */

        .login-card{
            width:430px;
            background:white;
            border:1px solid #e5e7eb;
            border-radius:18px;
            padding:40px;
            position:relative;
            z-index:5;
            box-shadow:0 5px 20px rgba(0,0,0,0.05);
        }

        /* TITLE */

        .title{
            text-align:center;
            margin-bottom:28px;
        }

        .title h2{
            font-size:30px;
            margin-bottom:8px;
            color:#0f172a;
        }

        /* ERROR BOX */

        .error-box{
            width:100%;
            background:#fee2e2;
            color:#dc2626;
            padding:14px;
            border-radius:10px;
            margin-bottom:20px;
            font-size:13px;
            text-align:center;
            border:1px solid #fecaca;
        }

        /* INPUT */

        .input-group{
            margin-bottom:20px;
        }

        .input-group label{
            display:block;
            margin-bottom:10px;
            font-size:14px;
            font-weight:600;
            color:#334155;
        }

        .input-box{
            position:relative;
        }

        .input-box i{
            position:absolute;
            left:15px;
            top:50%;
            transform:translateY(-50%);
            color:#94a3b8;
            font-size:14px;
        }

        .input-box .eye{
            left:auto;
            right:15px;
            cursor:pointer;
        }

        .input-box input{
            width:100%;
            height:48px;
            border:1px solid #dbeafe;
            border-radius:10px;
            padding:0 42px;
            outline:none;
            background:#f8fafc;
            font-size:14px;
        }

        .input-box input:focus{
            border-color:#2563eb;
            background:white;
        }

        /* OPTIONS */

        .options{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:24px;
        }

        .remember{
            display:flex;
            align-items:center;
            gap:6px;
            font-size:13px;
            color:#64748b;
        }

        .forgot{
            font-size:13px;
            color:#2563eb;
            font-weight:600;
        }

        /* BUTTON */

        .login-btn{
            width:100%;
            height:48px;
            border:none;
            background:#0f4c9c;
            color:white;
            border-radius:10px;
            font-size:14px;
            font-weight:600;
            cursor:pointer;
        }

        .login-btn:hover{
            background:#0b3f85;
        }

        /* FOOTER */

        footer{
            width:100%;
            height:55px;
            background:white;
            border-top:1px solid #e5e7eb;
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:0 25px;
        }

        .footer-left{
            font-size:11px;
            color:#64748b;
        }

        .footer-right{
            display:flex;
            gap:20px;
        }

        .footer-right a{
            font-size:11px;
            color:#64748b;
        }

        @media(max-width:768px){

            .login-card{
                width:90%;
                padding:30px;
            }

        }

    </style>

</head>
<body>

    <!-- NAVBAR -->

    <div class="navbar">

        <div class="logo">
            GeoSchool GIS
        </div>

        <div class="menu">
            <a href="<?= base_url('/') ?>">Beranda</a>
        </div>

    </div>

    <!-- MAIN -->

    <div class="main">

        <div class="bg-line"></div>
        <div class="bg-line2"></div>

        <!-- LOGIN CARD -->

        <div class="login-card">

            <div class="title">

                <h2>Login Admin</h2>

            </div>

            <!-- ERROR MESSAGE -->

            <?php if(session()->getFlashdata('error')) : ?>

                <div class="error-box">

                    <?= session()->getFlashdata('error'); ?>

                </div>

            <?php endif; ?>

            <form action="<?= base_url('admin/processLogin') ?>"
            method="POST">

                <!-- USERNAME -->

                <div class="input-group">

                    <label>Username</label>

                    <div class="input-box">

                        <i class="fa-regular fa-user"></i>

                        <input type="text"
                        name="username"
                        placeholder="Masukkan username"
                        required>

                    </div>

                </div>

                <!-- PASSWORD -->

                <div class="input-group">

                    <label>Password</label>

                    <div class="input-box">

                        <i class="fa-solid fa-lock"></i>

                        <input type="password"
                        id="password"
                        name="password"
                        placeholder="••••••••"
                        required>

                        <i class="fa-regular fa-eye eye"
                        onclick="togglePassword()"></i>

                    </div>

                </div>

                <!-- OPTIONS -->

                <div class="options">

                    <div class="remember">

                        <input type="checkbox">

                        Ingat Saya

                    </div>

                    <a href="#"
                    class="forgot">

                        Lupa Password?

                    </a>

                </div>

                <!-- BUTTON -->

                <button type="submit"
                class="login-btn">

                    Login

                </button>

            </form>

        </div>

    </div>

    <!-- FOOTER -->

    <footer>

        <div class="footer-left">

            © 2026 GeoSchool GIS.
            Seluruh Hak Cipta Dilindungi.

        </div>

        <div class="footer-right">

            <a href="#">
                Kebijakan Privasi
            </a>

            <a href="#">
                Syarat & Ketentuan
            </a>

        </div>

    </footer>

    <script>

        function togglePassword(){

            var password =
            document.getElementById('password');

            if(password.type === 'password'){

                password.type = 'text';

            }else{

                password.type = 'password';

            }

        }

    </script>

</body>
</html>
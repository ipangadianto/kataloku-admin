<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Login Admin | Kataloku</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/css/tabler.min.css">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{

    overflow:hidden;

    background:
    linear-gradient(
    135deg,
    #F7FCFD 0%,
    #EEF9FA 55%,
    #FFFFFF 100%);

}

/* ===========================
BACKGROUND
=========================== */

.page{

    width:100vw;

    height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

    position:relative;

    overflow:hidden;

}

.blob{

    position:absolute;

    border-radius:50%;

    background:#31B2BF;

    opacity:.08;

    filter:blur(10px);

    animation:float 18s ease-in-out infinite;

}

.blob:nth-child(1){

    width:320px;
    height:320px;

    top:-120px;
    left:-80px;

}

.blob:nth-child(2){

    width:240px;
    height:240px;

    right:-80px;
    top:120px;

    animation-delay:4s;

}

.blob:nth-child(3){

    width:180px;
    height:180px;

    bottom:-60px;
    left:40%;

    animation-delay:8s;

}

@keyframes float{

    0%{

        transform:
        translateY(0)
        translateX(0);

    }

    50%{

        transform:
        translateY(-25px)
        translateX(25px);

    }

    100%{

        transform:
        translateY(0)
        translateX(0);

    }

}

/* ===========================
LAYOUT
=========================== */

.container-login{

    width:1080px;

    max-width:92%;

    display:flex;

    justify-content:space-evenly;

    align-items:center;

    gap:70px;
    

}

.left{

    width:46%;

    display:flex;

    flex-direction:column;

    justify-content:center;

    animation:fadeLeft .8s ease;

   

}

.right{

    width:420px;

    animation:
    fadeRight
    .8s ease;

}

@keyframes fadeLeft{

    from{

        opacity:0;

        transform:
        translateX(-40px);

    }

    to{

        opacity:1;

        transform:
        translateX(0);

    }

}

@keyframes fadeRight{

    from{

        opacity:0;

        transform:
        translateX(40px);

    }

    to{

        opacity:1;

        transform:
        translateX(0);

    }

}

/* ===========================
LEFT
=========================== */

.logo{

    width:120px;

    margin:0 0 8px 0;

    display:block;

}


.subtitle{

    color:#6B7280;

    line-height:1.7;

    font-size:16px;

    max-width:430px;

    margin:0 0 18px 0;

}

.feature{

    display:flex;

    align-items:center;

    gap:12px;

    margin-bottom:12px;

    color:#374151;

    font-size:16px;

}

.feature i{

    color:#31B2BF;

    font-size:20px;

}
.title{

    font-size:36px;

    font-weight:700;

    line-height:1.15;

    color:#1F2937;

    margin:0 0 6px 0;

}

/* ===========================
LOGIN CARD
=========================== */

.login-card{

    background:white;

    border-radius:24px;

    padding:42px;

    box-shadow:
    0 20px 50px
    rgba(0,0,0,.08);

    transition:.45s;

}

.login-card:hover{

    transform:translateY(-4px);

    box-shadow:
    0 28px 65px
    rgba(0,0,0,.10);

}

.login-title{

    font-size:30px;

    font-weight:700;

    color:#1F2937;

    margin-bottom:8px;

}

.login-desc{

    color:#6B7280;

    margin-bottom:35px;

}

.form-label{

    font-weight:600;

    color:#374151;

    margin-bottom:8px;

}

.form-control{

    height:54px;

    border-radius:14px;

    border:1px solid #D8DEE4;

    transition:.25s;

}

.form-control:focus{

    border-color:#31B2BF;

    box-shadow:
    0 0 0 4px
    rgba(49,178,191,.15);

}

.password-group{

    position:relative;

}

.password-toggle{

    position:absolute;

    top:50%;

    right:18px;

    transform:translateY(-50%);

    cursor:pointer;

    color:#9CA3AF;

}

.btn-login{

    width:100%;

    height:56px;

    border:none;

    border-radius:14px;

    background:#31B2BF;

    color:white;

    font-size:16px;

    font-weight:600;

    transition:.3s;

}

.btn-login:hover{

    background:#289EAB;

    transform:translateY(-2px);

}

.alert{

    border-radius:14px;

}

@media(max-width:992px){

    .left{

        display:none;

    }

    .container-login{

        justify-content:center;

        width:100%;

        padding:20px;

    }

}

</style>

</head>

<body>

<div class="page">

    <div class="blob"></div>

    <div class="blob"></div>

    <div class="blob"></div>

    <div class="container-login">

        <!-- LEFT -->

        <div class="left">

            <img
                src="{{ asset('images/logo.png') }}"
                class="logo">

            <div class="title">

                Kelola Produk
                <br>
                Lebih Mudah

            </div>

            <div class="subtitle">

                Sistem manajemen katalog produk modern
                untuk UMKM, Distributor dan Sales.

            </div>

            <div class="feature">

                <i class="ti ti-circle-check"></i>

                <span>Manajemen Produk</span>

            </div>

            <div class="feature">

                <i class="ti ti-circle-check"></i>

                <span>Kelola Banner Promosi</span>

            </div>

            <div class="feature">

                <i class="ti ti-circle-check"></i>

                <span>Laporan Penjualan</span>

            </div>

            <div class="version">

                Version 1.0

            </div>

        </div>

        <!-- RIGHT -->

        <div class="right">

            <div class="login-card">

                <div class="login-title">

                    Selamat Datang

                </div>

                <div class="login-desc">

                    Silakan login untuk masuk ke Dashboard Kataloku.

                </div>

                @if ($errors->any())

<div class="alert alert-danger">

    <i class="ti ti-alert-circle me-2"></i>

    {{ $errors->first() }}

</div>

@endif

<form
    id="loginForm"
    action="{{ route('login.authenticate') }}"
    method="POST">

    @csrf

    <div class="mb-3">

        <label class="form-label">

            Email

        </label>

        <input
            type="email"
            name="email"
            class="form-control"
            placeholder="admin@kataloku.com"
            value="{{ old('email') }}"
            required>

    </div>

    <div class="mb-4">

        <label class="form-label">

            Password

        </label>

        <div class="password-group">

            <input
                id="password"
                type="password"
                name="password"
                class="form-control"
                placeholder="Masukkan password"
                required>

            <i
                id="togglePassword"
                class="ti ti-eye password-toggle">

            </i>

        </div>

    </div>

    <button
        id="loginButton"
        type="submit"
        class="btn-login">

        Login

    </button>

</form>

</div>

</div>

</div>

<script>

const toggle =
document.getElementById("togglePassword");

const password =
document.getElementById("password");

toggle.onclick=function(){

    if(password.type==="password"){

        password.type="text";

        this.classList.replace(
            "ti-eye",
            "ti-eye-off"
        );

    }else{

        password.type="password";

        this.classList.replace(
            "ti-eye-off",
            "ti-eye"
        );

    }

};

document
.getElementById("loginForm")
.addEventListener(
"submit",
function(){

    const btn=
    document.getElementById(
    "loginButton"
    );

    btn.disabled=true;

    btn.innerHTML=
    '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';

    document.querySelector(".left").style.transition=".6s";
    document.querySelector(".right").style.transition=".6s";

    document.querySelector(".left").style.transform="translateX(-80px)";
    document.querySelector(".left").style.opacity="0";

    document.querySelector(".right").style.transform="translateX(80px)";
    document.querySelector(".right").style.opacity="0.25";

});

</script>

</body>

</html>
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Kataloku Admin')</title>

    <!-- Tabler -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/css/tabler.min.css">

    <!-- Tabler Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body>

<div class="kk-overlay"></div>

<div class="kk-wrapper">

    <!-- SIDEBAR -->
    <aside class="kk-sidebar" id="kkSidebar">

        @include('partials.sidebar')

    </aside>

    <!-- MAIN -->
    <section class="kk-main">

        <!-- NAVBAR -->
        @include('partials.navbar')

        <!-- CONTENT -->
        <main class="kk-content">

            @yield('content')

        </main>

        

    </section>

</div>

<script src="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/js/tabler.min.js"></script>

<script>

document.addEventListener("DOMContentLoaded", function () {

    const sidebar = document.getElementById("kkSidebar");
    const toggle = document.getElementById("kkMenuToggle");
    const overlay = document.querySelector(".kk-overlay");

    if(toggle){

        toggle.addEventListener("click", function(){

            sidebar.classList.toggle("show");
            overlay.classList.toggle("show");

        });

    }

    if(overlay){

        overlay.addEventListener("click", function(){

            sidebar.classList.remove("show");
            overlay.classList.remove("show");

        });

    }

    // Tutup sidebar setelah klik menu
    document.querySelectorAll(".kk-menu-item").forEach(function(item){

        item.addEventListener("click", function(){

            if(window.innerWidth <= 991){

                sidebar.classList.remove("show");
                overlay.classList.remove("show");

            }

        });

    });

});

</script>

@stack('scripts')

</body>

</html>
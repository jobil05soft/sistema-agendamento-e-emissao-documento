<style>
    body {
        font-family: Arial, sans-serif;
    }

</style>

<body class="starter-page-page">

    <header id="header" class="header d-flex align-items-center sticky-top">
        <div class="container-fluid container-xl position-relative d-flex align-items-center">

            <a href="?a=inicio" class="logo d-flex align-items-center me-auto">
                <img src="assets/img/logo.png" alt="">
                <h1 class="sitename"><?= APP_NAME ?></h1>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="?a=inicio" class="active">Home</a></li>
                    <li><a href="?a=lista_servicos" class="">Serviços</a></li>


                    <!-- verifica se existe cliente na sessao -->
                    <?php if (\core\classes\Store::clienteLogado()): ?>

                        <li><a href="?a=perfil"><i class="fas fa-user"></i> <?= $_SESSION['usuario'] ?></a></li>
                        <li><a href="?a=logout" class="nav-item"><i class="fas fa-sign-out-alt text-dark"></i>Logout</a></li>

                    <?php else: ?>

                        <li><a href="?a=login" class="nav-item">Login</a></li>
                        <li><a href="?a=novo_cliente" class="nav-item">Criar conta</a></li>

                    <?php endif; ?>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

            <a class="btn-getstarted" href="?a=pagina_agendamento">Agendar</a>

        </div>
    </header>

    <main class="main">

        <!-- Page Title -->
        <div class="page-title" data-aos="fade">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Página Não Encontrada</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="?a=inicio">Inicio</a></li>
                        <li class="current">Página Não Encontrada</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <!-- Starter Section Section -->
        <section id="starter-section" class="starter-section section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h1 class="" style="font-size: 100px;">Erro 404</h1>
                <p>Página não Encontrada</p>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up">
                <div class="row gy-5">
                    

                </div>


            </div>

        </section><!-- /Starter Section Section -->

    </main>
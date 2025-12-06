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

                        <a href="?a=perfil"><i class="fas fa-user"></i> <?= $_SESSION['usuario'] ?></a>
                        <a href="?a=logout" class="nav-item">Logout</a>


                    <?php else: ?>

                        <a href="?a=login" class="nav-item">Login</a>
                        <a href="?a=novo_cliente" class="nav-item">Criar conta</a>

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
                <h1 class="mb-2 mb-lg-0">Página de Agendamento</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="?a=inicio">Inicio</a></li>
                        <li class="current">Página de Agendamento</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <!-- Starter Section Section -->
        <section id="starter-section" class="starter-section section">

            <div class="container" data-aos="fade-up">
                <div class="row gy-5">

                    <div class="col-lg-12" data-aos="fade-up" data-aos-delay="100">
                        <h5>Agendamento Feito com Sucesso</h5>
                        <hr>

                        <p>O seu agendamento para a emissão do bilhete de identidade foi feito com sucesso</p>
                        <p>Dirija-se a nossa instalação no dia agendado, de preferencia 20 minutos antes.</p>
                        <p>Foi gerado um PDF que comprova o seu agendamento</p>

                        <div class="text-center">
                            <a href="?a=inicio" class="btn-getstarted">Inicio</a>
                            <a href="?a=baixar_comprovativo&n=<?= $ficheiro ?>" class="btn-getstarted">Download do comprovativo<i class="fa fa-edit"></i></a>
                        </div>
                    </div>
                </div>


            </div>

        </section><!-- /Starter Section Section -->

    </main>
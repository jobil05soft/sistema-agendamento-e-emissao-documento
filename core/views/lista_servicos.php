<body class="starter-page-page">

    <header id="header" class="header d-flex align-items-center sticky-top">
        <div class="container-fluid container-xl position-relative d-flex align-items-center">

            <a href="?a=inicio" class="logo d-flex align-items-center me-auto">
                <img src="assets/img/logo.png" alt="">
                <h1 class="sitename"><?= APP_NAME ?></h1>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="?a=inicio">Home</a></li>
                    <li><a href="?a=lista_servicos" class="active">Serviços</a></li>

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
                <h1 class="mb-2 mb-lg-0">Lista de Serviços</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="?a=inicio">Inicio</a></li>
                        <li class="current">Lista de Serviços</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <!-- Services Section -->
        <section id="services" class="services section light-background">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Todos Serviços</h2>
                <p>Todos os serviços da instituição que podem serem emitidos e agendados</p>
            </div><!-- End Section Title -->

            <div class="container">

                <div class="row g-5">
                    <?php if (empty($servicos)): ?>
                        <p>Nenhum serviço disponível encontrado.</p>
                    <?php else: ?>
                        <?php
                        // Limitar os serviços aos três primeiros
                        // $servicos = array_slice($servicos, 0, 4);
                        foreach ($servicos as $servico):
                        ?>
                            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                                <div class="service-item item-cyan position-relative">
                                    <i class="bi bi-activity icon"></i>
                                    <div>
                                        <h3><?= htmlspecialchars($servico->designacao, ENT_QUOTES, 'UTF-8') ?> - <span style="font-size:medium;"><?= $servico->fins ?></span></h3>
                                        <a href="?a=detalhe_servico&id=<?= \core\classes\Store::aesEncriptar($servico->id_servico) ?>" class="read-more stretched-link">
                                            Learn More <i class="bi bi-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div><!-- End Service Item -->
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>



            </div>

        </section><!-- /Services Section --> <!-- Starter Section Section -->

    </main>
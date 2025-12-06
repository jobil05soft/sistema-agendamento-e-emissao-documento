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
                <h1 class="mb-2 mb-lg-0">Pedido de Emissão</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="?a=inicio">Inicio</a></li>
                        <li class="current">Pedido de Emissão</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <!-- Starter Section Section -->
        <section id="starter-section" class="starter-section section">

            <div class="container" data-aos="fade-up">
                <div class="row gy-5">

                    <div class="col-lg-12" data-aos="fade-up" data-aos-delay="100">
                        <h5>Pedido de Emissão Feito com sucesso</h5>
                        <hr>

                        <p>O seu pedido de emissão foi efectuado com sucesso.</p>
                        <p>O seu Pedido será processada após confirmação do pagamento.</p>
                        <p>Dirigi a um banco para efetual o pagamento ou a rede multicaixa na opção pagamento ao estado.</p>
                        <hr>


                        <hr>

                        <h5>Dados de Pagamento</h5>
                        <hr>
                        <p>Rup: <strong><?= number_format($rup, 0, '', ' ') ?></strong></p>
                        <p>Total a pagar: <strong><?= $valor ?>kz</strong></p>


                        <div class="">
                            <a href="?a=inicio" class="btn btn-primary">Inicio</a>
                        </div>
                    </div>
                </div>


            </div>

        </section><!-- /Starter Section Section -->

    </main>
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
                        <h5>Seu Agendamento - Resumo</h5>
                        <hr>

                        <div class="row">

                            <div class="col">
                                <p>Nome: <strong><?= $dados['nome'] ?></strong></p>
                                <p>Email: <strong><?= $dados['email'] ?></strong></p>
                                <p>Telefone: <strong><?= $dados['telefone'] ?></strong></p>
                                <p>Morada: <strong><?= $dados['morada'] ?></strong></p>
                            </div>

                            <div class="col">
                                <?php
                                setlocale(LC_TIME, 'pt_BR', 'pt_BR_utf-8', 'portuguese');
                                $timestemp = strtotime($horario->data);
                                $data = strftime('%d de %B de %Y', $timestemp);
                                ?>
                                <p>Data: <strong><?= $data ?></strong></p>
                                <p>Hora: <strong><?= date('H:i', strtotime($horario->hora)) ?></strong></p>
                                <p>Código: <strong><?= $dados['codigo'] ?></strong></p>

                            </div>
                        </div>

                        <div class="text-center">
                            <a href="?a=concluir_agendamento" class="btn-getstarted" style="a:hover{color: #0000 !important}">CONCLUIR AGENDAMENTO</a>
                        </div>
                    </div>
                </div>


            </div>

        </section><!-- /Starter Section Section -->

    </main>
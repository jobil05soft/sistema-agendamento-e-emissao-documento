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

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Agendamento</h2>
                <p>Para evitar bichas e atrasos desnecessários, faça ja o seu Agendamento</p>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up">
                <div class="row gy-5">
                    <div class="col-lg-6 offset-3 my-0 pb-0">

                        <?php if (isset($_SESSION['erro'])): ?>
                            <div class="mt-3 alert alert-danger text-center">
                                <?= $_SESSION['erro'] ?>
                                <?php unset($_SESSION['erro']); ?>
                            </div>
                        <?php endif; ?>
                    </div>


                    <?php if (empty($cliente)): ?>
                        <form action="?a=pagina_agendamento_submit" method="post">
                            <div class="col-lg-5 offset-3 mt-0" data-aos="fade-up" data-aos-delay="100">
                                <h5>Dados Pessoais</h5>
                                <hr>
                                <div class="form-group">
                                    <label><strong>Nome Completo</strong></label>
                                    <input type="text" class="form-control mb-3" name="nome" id="text_nome" pattern="^[A-Za-zÀ-ÿ\s]+" title="Nome Inválido" required>
                                </div>
                                <div class="form-group">
                                    <label><strong>Email</strong></label>
                                    <input type="email" class="form-control mb-3" placeholder="hello@example.com" name="email" id="text_email" required>
                                </div>

                                <div class="form-group">
                                    <label><strong>Telefone</strong></label>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text">+244</span> <!-- Prefixo de Angola, por exemplo -->
                                        <input type="tel" maxlength="9" pattern="\d*" class="form-control" name="telefone" id="text_telefone">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label><strong>Morada</strong></label>
                                    <input type="text" class="form-control mb-3" name="morada" id="text_morada" required>
                                </div>

                                <div class="form-group mb-2">
                                    <label><strong>Tipo de Serviço</strong></label>
                                    <div class="">
                                        <select name="servico" class="form-control" required>
                                            <option value=""></option>
                                            <?php foreach ($servicos as $servico): ?>
                                                <option value="<?= $servico->id_servico ?>"><?= $servico->designacao ?> - <?= $servico->fins ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="text-center my-3">
                                    <button type="submit" class="btn-getstarted">Seguinte</button>
                                </div>
                            </div>
                        </form>

                    <?php else: ?>
                        <form action="?a=pagina_agendamento_submit" method="post">
                            <div class="col-lg-5 offset-3" data-aos="fade-up" data-aos-delay="100" id="dados_agendamento">
                                <h5>Dados Pessoais</h5>
                                <hr>
                                <div class="form-group">
                                    <label><strong>Nome</strong></label>
                                    <input type="text" class="form-control mb-3" name="nome" id="text_nome" value="<?= $cliente->nome ?> <?= $cliente->sobrenome ?>" readonly pattern="^[A-Za-zÀ-ÿ\s]+">
                                </div>
                                <div class="form-group">
                                    <label><strong>Email</strong></label>
                                    <input type="email" class="form-control mb-3" name="email" id="text_email" value="<?= $cliente->email ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label><strong>Telefone</strong></label>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text">+244</span> <!-- Prefixo de Angola, por exemplo -->
                                        <input type="tel" maxlength="9" pattern="\d*" class="form-control" name="telefone" id="text_telefone" value="<?=$cliente->telefone?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label><strong>Morada</strong></label>
                                    <input type="text" class="form-control mb-3" name="morada" id="text_morada" value="<?= $cliente->comuna ?>" required>
                                </div>

                                <div class="form-group mb-2">
                                    <label><strong>Tipo de Serviço</strong></label>
                                    <div class="">
                                        <select name="servico" class="form-control" required>
                                            <option value=""></option>
                                            <?php foreach ($servicos as $servico): ?>
                                                <option value="<?= $servico->id_servico ?>"><?= $servico->designacao ?> - <?= $servico->fins ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="text-center my-3">
                                    <button type="submit" class="btn btn-primary">Seguinte</button>
                                </div>
                            </div>
                        </form>
                    <?php endif; ?>

                </div>


            </div>

        </section><!-- /Starter Section Section -->

    </main>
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
                <h1 class="mb-2 mb-lg-0">Emissão de Documentos</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="?a=inicio">Inicio</a></li>
                        <li class="current">Emissão de Documentos</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <!-- Starter Section Section -->
        <section id="starter-section" class="starter-section section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Emissão de Documentos</h2>
                <p>Emite documentos de forma rápida e segura</p>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up">


                <div class="col-lg-12">
                    <?php if (isset($_SESSION['erro'])): ?>
                        <div class="p-2 alert alert-danger text-center">
                            <?= $_SESSION['erro'] ?>
                            <?php unset($_SESSION['erro']); ?>
                        </div>
                    <?php endif; ?>
                </div>




                <form action="?a=emissao_sbumit" method="post" enctype="multipart/form-data">

                    <div class="accordion" id="accordionPanelsStayOpenExample">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseOne" aria-expanded="true" aria-controls="panelsStayOpen-collapseOne">
                                    Dados Pessoais
                                </button>
                            </h2>
                            <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse show p-3">
                                <div class="col-lg-12" data-aos="fade-up" data-aos-delay="100">


                                    <div class="row">

                                        <div class="col-lg-6 form-group">
                                            <label><strong>Nome</strong></label>
                                            <input type="text" name="nome" class="form-control mb-3" pattern="^[A-Za-zÀ-ÿ\s]+" value="<?= $cliente->nome ?>">
                                        </div>

                                        <div class="col-lg-6 form-group">
                                            <label><strong>Sobrenome</strong></label>
                                            <input type="text" name="sobrenome" class="form-control mb-3" pattern="^[A-Za-zÀ-ÿ\s]+" value="<?= $cliente->sobrenome ?>">
                                        </div>

                                        <div class="col-lg-6 form-group">
                                            <label><strong>Telefone</strong></label>
                                            <div class="input-group mb-3">
                                                <span class="input-group-text">+244</span> <!-- Prefixo de Angola, por exemplo -->
                                                <input type="tel" maxlength="9" name="telefone" class="form-control" pattern="\d*" placeholder="" value="<?= $cliente->telefone ?>">
                                            </div>
                                        </div>

                                        <div class="col-lg-6 form-group">
                                            <label><strong>Numero do Bilhete</strong></label>
                                            <input type="text" maxlength="14" name="numero_bilhte" class="form-control mb-3" placeholder="123456789KN123" name="bilhete" value="<?= $cliente->bilhete ?>">
                                        </div>

                                        <div class="col-lg-6 form-group">
                                            <label><strong>Data de Emissão do BI</strong></label>
                                            <input type="date" name="data_emissao" class="form-control mb-3" value="<?= $cliente->data_emissao_bilhete ?>">
                                        </div>

                                        <div class="col-lg-6 form-group">
                                            <label><strong>Nome do Pai</strong></label>
                                            <input type="text" name="nome_do_pai" class="form-control mb-3" pattern="^[A-Za-zÀ-ÿ\s]+" placeholder="" value="<?= $cliente->nome_pai ?>">
                                        </div>
                                        <div class="col-lg-6 form-group">
                                            <label><strong>Nome da Mãe</strong></label>
                                            <input type="text" name="nome_da_mae" class="form-control mb-3" placeholder="" pattern="^[A-Za-zÀ-ÿ\s]+" value="<?= $cliente->nome_mae ?>">
                                        </div>


                                        <div class="col-lg-6 form-group">
                                            <label><strong>Data de nascimento</strong></label>
                                            <input type="date" name="data_nascimento" class="form-control mb-3" placeholder="" value="<?= $cliente->data_nasc ?>">
                                        </div>

                                        <div class="col-lg-6 mb-3 row  text-dark">
                                            <label>Estado Civil</label>
                                            <select name="estado_civil" class="form-control">
                                                <option value="">seleciona uma opção</option>
                                                <option value="solteiro">Solteiro/a</option>
                                                <option value="casado">Casado/a</option>
                                            </select>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseTwo" aria-expanded="false" aria-controls="panelsStayOpen-collapseTwo">
                                    Dados de Localização
                                </button>
                            </h2>
                            <div id="panelsStayOpen-collapseTwo" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    <div class="col-lg-12" data-aos="fade-up" data-aos-delay="100">

                                        <div class="row">

                                            <div class="col-lg-6 form-group">
                                                <label><strong>Província</strong></label>
                                                <input type="text" name="provinca" class="form-control mb-3" pattern="^[A-Za-zÀ-ÿ\s]+" value="<?= $cliente->provincia ?>">
                                            </div>

                                            <div class="col-lg-6 form-group">
                                                <label><strong>Municipio</strong></label>
                                                <input type="text" name="municipio" class="form-control mb-3" pattern="^[A-Za-zÀ-ÿ\s]+" value="<?= $cliente->municipio ?>">
                                            </div>

                                            <div class="col-lg-6 form-group">
                                                <label><strong>Comuna</strong></label>
                                                <input type="text" name="comuna" class="form-control mb-3" pattern="^[A-Za-zÀ-ÿ\s]+" value="<?= $cliente->comuna ?>">
                                            </div>



                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseThree" aria-expanded="false" aria-controls="panelsStayOpen-collapseThree">
                                    Escolha do documetno
                                </button>
                            </h2>

                            <div id="panelsStayOpen-collapseThree" class="accordion-collapse collapse p-3">
                                <div class="col-lg-12" data-aos="fade-up" data-aos-delay="100">


                                    <div class="row">

                                        <div class="col-lg-6 mb-3 row  text-dark">
                                            <label>Tipo de Documento:</label>
                                            <div class="">
                                                <select name="servico" class="form-control">
                                                    <option value=""></option>
                                                    <?php foreach ($servicos as $servico): ?>
                                                        <option value="<?= $servico->id_servico ?>"><?= $servico->designacao ?> - <?= $servico->fins ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 mb-3 my-2 form-group">
                                            <label><strong>Bilhete de identidade</strong></label><br>
                                            <input type="file" name="ficheiro" accept="application/pdf">
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mx-0 my-4">
                        <button type="submit" class="btn btn-warning">Submeter</button>
                    </div>
                </form>


            </div>

        </section><!-- /Starter Section Section -->

    </main>
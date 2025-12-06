<body>
    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">

        <!-- header / navbar -->
        <?php include(__DIR__ . '/layouts/header.php') ?>

        <!-- Sliderbar menu -->
        <?php include(__DIR__ . '/layouts/admin_menu.php') ?>


        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
            <!-- row -->
            <div class="container-fluid">

                <div class="row page-titles mx-0">
                    <div class="col-sm-6 p-md-0">
                        <div class="welcome-text">
                            <h4>Inicio</h4>
                            <p class="mb-0">Inicio de toda actividade do Adminstrador - Resumo</p>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Main</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Inicio</a></li>
                        </ol>
                    </div>
                </div>

                <hr class="bg-dark">
                <h4 class="card-title">AGENDAMENTOS</h4>
                <?php if ($total_agendamentos_pendentes == 0): ?>
                    <p class="text-a1a1a1">Não existem agendamentos pendentes.</p>
                <?php else: ?>
                    <div class="alert alert-primary solid">
                        <span class="me-3">Existem agendamentos pendentes: <strong><?= $total_agendamentos_pendentes ?></strong></span>
                        <a class="text-light" href="?a=lista_agendamento&f=pendente">Ver</a>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-lg-3 col-sm-6">
                        <div class="card">
                            <div class="stat-widget-two card-body">
                                <div class="stat-content">
                                    <div class="stat-text text-primary">Total Agendado</div>
                                    <div class="stat-digit">

                                        <a href="?a=lista_agendamento"> <i class="fas fa-clock mx-2 text-primary"></i> </a>
                                        <?= $total ?>
                                    </div>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar progress-bar-primary w-85" role="progressbar"
                                        aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="card">
                            <div class="stat-widget-two card-body">
                                <div class="stat-content">
                                    <div class="stat-text text-success">Tratados</div>
                                    <div class="stat-digit">
                                        <a href="?a=lista_agendamento&f=concluido"> <i class="fas fa-check-double mx-2 text-success"></i> </a>

                                        <?= $total_agendamentos_concluidas ?>
                                    </div>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar progress-bar-success w-75" role="progressbar"
                                        aria-valuenow="78" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="card">
                            <div class="stat-widget-two card-body">
                                <div class="stat-content">
                                    <div class="stat-text text-warning">Perdidos</div>
                                    <div class="stat-digit">

                                        <a href="?a=lista_agendamento"> <i class="fas fa-exclamation text-warning"></i></a>

                                        <?= $total_agendamentos_perdidos ?>
                                    </div>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar progress-bar-warning w-50" role="progressbar"
                                        aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="card">
                            <div class="stat-widget-two card-body">
                                <div class="stat-content">
                                    <div class="stat-text text-danger">Cancelados</div>
                                    <div class="stat-digit">
                                        <a href="?a=lista_agendamento&f=cancelada"> <i class="fas fa-ban mx-2 text-danger"></i> </a>

                                        <?= $total_agendamentos_canceladas ?>
                                    </div>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar progress-bar-danger w-65" role="progressbar"
                                        aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                        <!-- /# card -->
                    </div>
                    <!-- /# column -->
                </div>

                <hr class="bg-dark">

                <h4 class="card-title">EMISSÃO DE DOCUMENTOS</h4>
                <?php if ($resumos_emissao['PENDENTE'] == 0): ?>
                    <p class="text-a1a1a1">Não existem pedidos de emissão pendentes.</p>
                <?php else: ?>
                    <div class="alert alert-primary solid">
                        <span class="me-3">Existem pedidos de emissão pendentes: <strong><?= $resumos_emissao['PENDENTE'] ?></strong></span>
                        <a class="text-light" href="?a=lista_pedido_emissao&f=pendente">Ver</a>
                    </div>
                <?php endif; ?>

               

                <div class="row">
                    <div class="col-lg-3 col-sm-6">
                        <div class="card">
                            <div class="stat-widget-two card-body">
                                <div class="stat-content">
                                    <div class="stat-text text-primary">Total Agendado</div>
                                    <div class="stat-digit">

                                        <a href="?a=lista_pedido_emissao"> <i class="fas fa-clock mx-2 text-primary"></i> </a>
                                        <?= $resumos_emissao['total'] ?>
                                    </div>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar progress-bar-primary w-85" role="progressbar"
                                        aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="card">
                            <div class="stat-widget-two card-body">
                                <div class="stat-content">
                                    <div class="stat-text text-success">Tratados</div>
                                    <div class="stat-digit">
                                        <a href="?a=lista_pedido_emissao&f=concluido"> <i class="fas fa-check-double mx-2 text-success"></i> </a>

                                        <?= $resumos_emissao['CONCLUIDO'] ?>
                                    </div>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar progress-bar-success w-75" role="progressbar"
                                        aria-valuenow="78" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6">
                        <div class="card">
                            <div class="stat-widget-two card-body">
                                <div class="stat-content">
                                    <div class="stat-text text-danger">Cancelados</div>
                                    <div class="stat-digit">
                                        <a href="?a=lista_pedido_emissao&f=cancelada"> <i class="fas fa-ban mx-2 text-danger"></i> </a>

                                        <?= $resumos_emissao['CANCELADO'] ?>
                                    </div>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar progress-bar-danger w-65" role="progressbar"
                                        aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                        <!-- /# card -->
                    </div>
                    <!-- /# column -->
                </div>


            </div>

            <div class="row">

                <!-- /# column -->
            </div>

            <div class="row">
                <div class="col-xl-8 col-lg-8 col-md-8">

                </div>
                <div class="col-xl-4 col-lg-4 col-md-4">

                </div>
            </div>

        </div>
    </div>
    <!--**********************************
            Content body end
        ***********************************-->
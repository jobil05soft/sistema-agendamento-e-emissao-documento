<body>
    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">

        <!-- header / navbar -->
        <?php include(__DIR__ . '/layouts/header.php') ?>

        <!-- Sliderbar menu -->
        <?php include(__DIR__ . '/layouts/menu.php') ?>


        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body text-dark">
            <!-- row -->
            <div class="container-fluid">

                <div class="row page-titles mx-0">
                    <div class="col-sm-6 p-md-0">
                        <div class="welcome-text">
                            <h4>Inicio</h4>
                            <p class="mb-0">Nenhum agendamento a ser processado</p>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Main</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Inicio</a></li>
                        </ol>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title text-primary">Pedidos Pendentes</h4>
                        <?php if ($pedidos == 0): ?>
                            <p class="text-a1a1a1">Não existem pedidos de emissão pendentes.</p>
                        <?php else: ?>
                            <div class="alert alert-primary solid">
                                <span class="me-3">Existem  <strong><?= $pedidos ?></strong></span> pedido/s de emissão pendentes.
                                <a class="text-light" href="?a=historico_pedidos">Ver</a>
                            </div>
                        <?php endif; ?>


                        <h4 class="card-title text-primary">Agendamentos Pendentes</h4>
                        <?php if ($agendamento == 0): ?>
                            <p class="text-a1a1a1">Não existem agendamentos pendentes.</p>
                        <?php else: ?>
                            <div class="alert alert-primary solid">
                                <span class="me-3">Existem <strong><?= $pedidos ?></strong></span> agendamento/s pendentes.
                                <a class="text-light" href="?a=historico_pedidos">Ver</a>
                            </div>
                        <?php endif; ?>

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
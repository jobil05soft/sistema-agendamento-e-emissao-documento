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
                            <h4>Horários</h4>
                            <p class="mb-0">Horários para agendamentos</p>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex" style="color: #000;">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="?a=lista_agendamento">Agendamneto</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Horários</a></li>
                        </ol>
                    </div>
                </div>



                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12">

                        <?php if (isset($_SESSION['erro'])): ?>
                            <div class="mt-3 alert alert-danger text-center">
                                <?= $_SESSION['erro'] ?>
                                <?php unset($_SESSION['erro']); ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="card">
                            <div class="card-body">

                                <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#addDateModal">
                                    <i class="fas fa-plus"></i>
                                </button>

                                <div class="" id="calendar"></div>

                            </div>
                        </div>


                        <div class="">
                            <div class="modal fade" id="addDateModal" tabindex="-1" aria-labelledby="addDateModal" aria-hidden="true">
                                <div class="modal-dialog text-dark">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Nova Data de Agendamento</h5>
                                            <!-- <button type="button" class="close" data-dismiss="modal"><span>&times;</span> -->
                                            <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>


                                        </div>
                                        <div class="modal-body">
                                            <form action="?a=criar_horarios" method="post">
                                                <div class="form-group">
                                                    <label><strong>Data</strong></label>
                                                    <input type="date" class="form-control" name="data" id="dateInput">
                                                </div>

                                                <div class="form-group">
                                                    <label><strong>Hora de Inicio</strong></label>
                                                    <input type="time" class="form-control" name="hora_inicio" value="08:00">
                                                </div>
                                                <div class="form-group">
                                                    <label><strong>Hora de Fim</strong></label>
                                                    <input type="time" class="form-control" name="hora_fim" value="15:00">
                                                </div>
                                                <div class="form-group">
                                                    <label><strong>Intervalo entre hoários</strong></label>
                                                    <input type="number" class="form-control" name="intervalo" value="30">
                                                </div>
                                                <div class="form-group">
                                                    <label><strong>Capacidade</strong></label>
                                                    <input type="number" class="form-control" name="capacidade" value="5">
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                                                    <button type="submit" class="btn btn-primary">Criar Horários</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!--**********************************
            Content body end
        ***********************************-->
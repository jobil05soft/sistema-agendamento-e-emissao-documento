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
                            <h4>Detalhe Agendamento</h4>
                            <p class="mb-0">Todas informações do agendamento...</p>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Agendamento</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Detalhe Agendamento</a></li>
                        </ol>
                    </div>
                </div>



                <div class="row">
                    <div class="col-xl-8 col-lg-8 col-md-8">
                        <div class="card">

                            <div class="card-body text-dark">
                                <div class="row mb-0 pb-0">

                                    <div class="col mb-0 pb-0">


                                        <div class="row mb-0 pb-0">

                                            <div class="col-8">
                                                <h5>Serviço: <strong><?= $detalhe_agendamento->servico ?> - <?= $detalhe_agendamento->fins ?></strong></h5>
                                            </div>
                                            <div class="col-4 text-end">
                                                <h5 class="">Código: <strong><?= $detalhe_agendamento->codigo ?></strong></h5>
                                            </div>
                                        </div>



                                    </div>

                                </div>

                                <hr>
                                <?php

                                // criar o PDF com os detalhes do documento
                                setlocale(LC_TIME, 'pt_BR', 'pt_BR_utf-8', 'portuguese');

                                ?>
                                <div class="row">
                                    <div class="col">
                                        <h5 class="pb-2">Nome:<br><strong><?= $detalhe_agendamento->nome . ' ' . $detalhe_agendamento->sobrenome ?></strong></h5>
                                        <h5 class="py-2">Email:<br><strong><?= $detalhe_agendamento->email ?></strong></h5>
                                        <h5 class="py-2">Telefone:<br><strong><?= $detalhe_agendamento->telefone ?></strong></h5>
                                    </div>

                                    <div class="col">
                                        <h5 class="pb-2">Data agendamento:<br><strong><?= strftime('%d de %B de %Y', strtotime($detalhe_agendamento->data)) ?></strong></h5>
                                        <h5 class="py-2">Hora agendamento:<br><strong><?= date('H:i', strtotime($detalhe_agendamento->hora)) ?></strong></h5>
                                        <h5 class="py-2">Endereço:<br><strong><?= $detalhe_agendamento->comuna ?></strong></h5>
                                    </div>
                                </div>


                                <hr>
                                <div class="row">
                                    <div class="col">
                                        <h5>Agendando em: <strong><?= date('d/m/Y - H:i', strtotime($detalhe_agendamento->created_at)) ?></strong></h5>
                                        <h5>Actualizado em: <strong><?= date('d/m/Y - H:i', strtotime($detalhe_agendamento->updated_at)) ?></strong></h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-4">
                        <div class="card">

                            <div class="card-body text-dark">
                                <div class="col">
                                    <h5 class="modal-title">Alterar Estado</h5>
                                    <hr>
                                    <button type="button" class="btn  btn-square btn-primary" onclick="apresentarModal()"><?= $detalhe_agendamento->status ?></button>
                                    <hr>
                                    <?php if ($detalhe_agendamento->status == 'CONCLUIDA'): ?>
                                        <div class="">
                                            <a href="?a=criar_pdf_agendamento&e=<?= core\classes\Store::aesEncriptar($detalhe_agendamento->id_agendamento) ?>" class="btn btn-square btn-dark btn-sm">PDF</a>
                                        </div>
                                    <?php endif; ?>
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

        <style>
            .status {
                font-size: 16px !important;
            }

            .status-link {
                text-decoration: underline !important;
                font-size: 16px !important;

                color: blue;
            }
        </style>
        <!-- modal -->
        <div class="modal fade" id="modalStatus" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Alterar estado do Agendamento</h5>
                    </div>
                    <div class="modal-body">


                        <div class="text-center">
                            <?php foreach (STATUS as $estado): ?>

                                <?php if ($detalhe_agendamento->status == $estado): ?>
                                    <p class="text-dark status"><?= $estado ?></p>
                                <?php else: ?>
                                    <p><a class="status-link" href="?a=agendamento_alterar_estado&e=<?= core\classes\Store::aesEncriptar($detalhe_agendamento->id_agendamento) ?>&s=<?= $estado ?>"><?= $estado ?></a></p>
                                <?php endif; ?>


                            <?php endforeach; ?>
                        </div>


                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function apresentarModal() {
                var modalStatus = new bootstrap.Modal(document.getElementById('modalStatus'));
                modalStatus.show();
            }
        </script>
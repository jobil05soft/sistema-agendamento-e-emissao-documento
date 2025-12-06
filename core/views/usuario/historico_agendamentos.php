<body>
    <style>
    </style>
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
        <div class="content-body">
            <div class="container-fluid">

                <div class="row page-titles mx-0">
                    <div class="col-sm-6 p-md-0">
                        <div class="welcome-text">
                            <h4>Histórico de Agendamento!</h4>
                            <p class="mb-0 red">Lista de todos agendamentos do usuário</p>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="?a=painel">Inicio</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Histórico de Agendamento</a></li>
                        </ol>
                    </div>
                </div>
                <!-- row -->


                <?php

                use core\classes\Store;
                ?>
                <div class="container-fluid card">
                    <div class="row ">
                        <div class="col-12 card-body">

                            <h3 class="">Histórico de Agendamento</h3>
                            <hr>

                            <?php if (count($historico_agendamentos) == 0) : ?>
                                <p class="text-center">Não existem agendamento registadas.</p>
                            <?php else : ?>

                                <table class="table table-striped text-dark" id="example">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Nome</th>
                                            <th>Email</th>
                                            <th>Data & Hora</th>
                                            <th>Serviço</th>
                                            <th>Fim</th>
                                            <th>codigo</th>
                                            <th>Estado</th>
                                            <th>Ação</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php foreach ($historico_agendamentos as $agendamento) : ?>
                                            <tr>
                                                <td><?= $agendamento->nome . ' ' . $agendamento->sobrenome ?></td>
                                                <td><?= $agendamento->email ?></td>
                                                <td><?= $agendamento->data . ' - ' . date('H:i', strtotime($agendamento->hora)) ?></td>
                                                <td><?= $agendamento->designacao ?></td>
                                                <td><?= $agendamento->fins ?></td>
                                                <td><?= $agendamento->codigo ?></td>

                                                <td>
                                                    <?php if ($agendamento->status == 'CONCLUIDO'): ?>
                                                        <span class="text-success"><?= $agendamento->status ?></span>
                                                    <?php elseif ($agendamento->status == 'CANCELADO'): ?>
                                                        <span class="text-danger"><?= $agendamento->status ?></span>

                                                    <?php else: ?>
                                                        <span class="text-primary"><?= $agendamento->status ?></span>

                                                    <?php endif; ?>
                                                </td>

                                                <td class="text-center">
                                                    <?php if ($agendamento->status != 'CANCELADO'): ?>
                                                        <a href="?a=cancelar_agendamento&id=<?= Store::aesEncriptar($agendamento->id_agendamento) ?>" title="Cancelar o agendamento"><i class="fa fa-trash text-danger "></i></a>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>

                                <p class="text-end">Total Agendamentos: <strong><?= count($historico_agendamentos) ?></strong></p>

                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--**********************************
            Content body end
        ***********************************-->
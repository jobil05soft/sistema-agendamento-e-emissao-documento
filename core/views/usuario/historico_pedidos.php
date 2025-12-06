<style>
    .link {
        color: blue !important;
    }
</style>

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
        <div class="content-body">
            <div class="container-fluid">

                <div class="row page-titles mx-0">
                    <div class="col-sm-6 p-md-0">
                        <div class="welcome-text">
                            <h4>Histórico de Pedidos de Emissao de Documento!</h4>
                            <p class="mb-0">Lista de todos os pedidos de emissão do usuário</p>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="?a=painel">Inicio</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Histórico de Pedidos</a></li>
                        </ol>
                    </div>
                </div>
                <!-- row -->


                <?php

                use core\classes\Store;
                ?>
                <div class="container-fluid card ">
                    <div class="row">
                        <div class="col-12">

                            <h3 class="mt-3">Histórico de Pedidos de Emissao de Documento</h3>
                            <hr class="mb-3">

                            <?php if (count($historico_pedidos) == 0) : ?>
                                <p class="text-center">Não existem pedidos registadas.</p>
                            <?php else : ?>

                                <table class="table table-striped text-dark">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Data do Pedido</th>
                                            <th>Código de Validação</th>
                                            <th>Estado</th>
                                            <th></th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php foreach ($historico_pedidos as $pedidos) : ?>
                                            <tr>
                                                <td><?= $pedidos->created_at ?></td>
                                                <td><?= $pedidos->codigo ?></td>
                                                <td>
                                                    <?php if ($pedidos->status == 'CONCLUIDO'): ?>
                                                        <span class="text-success"><?= $pedidos->status ?></span>
                                                    <?php elseif ($pedidos->status == 'CANCELADO'): ?>
                                                        <span class="text-danger"><?= $pedidos->status ?></span>

                                                    <?php else: ?>
                                                        <span class="text-primary"><?= $pedidos->status ?></span>

                                                    <?php endif; ?>
                                                </td>


                                                <td>
                                                    <a class="link" href="?a=detalhe_pedido&id=<?= Store::aesEncriptar($pedidos->id_emissao) ?>">Detalhes</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>

                                <p class="text-end text-dark">Total Pedidos: <strong><?= count($historico_pedidos) ?></strong></p>

                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--**********************************
            Content body end
        ***********************************-->
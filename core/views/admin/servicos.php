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
                            <h4>Serviços</h4>
                            <p class="mb-0">Nossos Serviços aparecem aqui</p>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Gerenciar</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Serviços</a></li>
                        </ol>
                    </div>
                </div>



                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12">

                        <div class="card">
                            <div class="card-body">

                                <?php if (empty($servicos)): ?>
                                    <p class="alert alert-warning text-dark">Nenhum Serviço encontrado</p>
                                <?php else: ?>

                                    <table class="table table-striped" id="tb_servico">
                                        <thead class="table-dark">
                                            <tr>
                                                <th class="text-light">Serviço</th>
                                                <th class="text-light">Efeito / Fins</th>
                                                <th class="text-light">Preço</th>
                                                <th class="text-light">Angendamento</th>
                                                <th class="text-light">Emissao</th>
                                                <th class="text-light">Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <?php foreach ($servicos as $servico): ?>
                                                <tr>
                                                    <td><?= $servico->designacao ?></td>
                                                    <td><?= $servico->fins ?></td>
                                                    <td>
                                                        <?php if ($servico->preco == '0.00'): ?>
                                                            <span class="text-danger"> Isento </span>
                                                        <?php else: ?>
                                                            <?= $servico->preco ?>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="">
                                                        <?= ucfirst($servico->status_agendado) ?>
                                                        <?php if ($servico->status_agendado == 'sim'): ?>
                                                            <a href="?a=marcar_agendado&opcao=desativar&id=<?= $servico->id_servico ?>" title="Desativar para não ser agendado"><i class="text-danger mx-3 fas fa-toggle-off"></i></a>
                                                        <?php else: ?>
                                                            <a href="?a=marcar_agendado&opcao=ativar&id=<?= $servico->id_servico ?>" title="Ativar para poder ser agendado"><i class="text-success mx-3 fas fa-toggle-on"></i></a>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="">

                                                        <?= ucfirst($servico->status_emissao) ?>
                                                        <?php if ($servico->status_emissao == 'sim'): ?>
                                                            <a href="?a=marcar_emissao&opcao=desativar&id=<?= $servico->id_servico ?>" title="Desativar para nao emitido"><i class="text-danger mx-3 fas fa-toggle-off"></i></a>
                                                        <?php else: ?>
                                                            <a href="?a=marcar_emissao&opcao=ativar&id=<?= $servico->id_servico ?>" title="Ativar para poder ser emitido"><i class="text-success mx-3 fas fa-toggle-on"></i></a>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <a href="?a=editar_servico&id=<?= $servico->id_servico ?>"><i class="fas fa-edit text-primary"></i></a>

                                                        <a href="?a=delete_servico&id=<?= $servico->id_servico ?>"><i class=" mx-3 fas fa-trash text-danger"></i></a>



                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                <?php endif; ?>


                                <div>
                                    <a href="?a=novo_servico" class="btn btn-primary"> <i class="fas fa-plus"></i></a>
                                </div>
                            </div>
                        </div>


                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-4 text-dark">

                    </div>
                </div>

            </div>
        </div>
        <!--**********************************
            Content body end
        ***********************************-->
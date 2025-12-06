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
                            <h4>Lista de Usuários</h4>
                            <p class="mb-0">Todos os usuários do Sistema</p>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">App</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Usuários</a></li>
                        </ol>
                    </div>
                </div>



                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <table class="table text-dark table-striped" id="tabela">
                                    <thead class="">
                                        <tr>
                                            <th>Nome de usuario</th>
                                            <th>Telefone</th>
                                            <th>Email</th>
                                            <th>Tipo de usuaário</th>
                                            <th class="text-center">Ativo</th>
                                            <th>Ação</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php foreach ($usuarios as $usuario): ?>
                                            <tr>
                                                <td><?= $usuario->nome ?> <?= $usuario->sobrenome ?></td>
                                                <td><?= $usuario->numero ?></td>
                                                <td><?= $usuario->email ?></td> <!-- ativo -->
                                                <td><?= ucfirst($usuario->tipo_user) ?></td> <!-- ativo -->
                                                <td class="text-center">
                                                    <?php if ($usuario->ativo == 1): ?>
                                                        <i class="fas fa-check-double text-success"></i>
                                                    <?php else: ?>
                                                        <i class="text-danger fas fa-times"></i></span>
                                                    <?php endif; ?>
                                                </td>

                                                <td class="text-center">
                                                    <?php if ($usuario->ativo == 1): ?>

                                                        <a href="?a=ativar_desativar_usuario&opcao=off&id=<?= $usuario->id_pessoa?>" title="Desativar">
                                                            <i class="text-danger fas fa-times-circle"></i></span>
                                                        </a>

                                                    <?php else: ?>

                                                        <a href="?a=ativar_desativar_usuario&opcao=on&id=<?= $usuario->id_pessoa?>" title="Ativar">
                                                            <i class="text-success fas fa-check-circle"></i></span>
                                                        </a>

                                                    <?php endif; ?>

                                                </td>


                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!--**********************************
            Content body end
        ***********************************-->
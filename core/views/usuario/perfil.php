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
                            <h4>Olá, Bem Vindo!</h4>
                            <p class="mb-0">Seu perfil de usuário</p>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">App</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Perfil</a></li>
                        </ol>
                    </div>
                </div>
                <!-- row -->

                <div class="container-fluid">
                    <div class="row my-3">
                        <div class="col text-center">
                            <a href="?a=alterar_dados_pessoais" class="btn btn-primary m-1"><i class="fas fa-edit"></i> Alterar dados pessoais</a>
                            <a href="?a=alterar_password" class="btn btn-primary m-1"><i class="fas fa-key"></i> Alterar a password</a>
                            <a href="?a=actualizar_foto" class="btn btn-primary m-1"><i class="far fa-list-alt"></i>Actualizar Foto</a>

                        </div>
                    </div>
                </div>

                <div class="container">
                    <div class="row my-5">
                        <div class="col">

                            <table class="table table-striped text-dark">

                                <?php foreach ($dados_cliente as $key => $value): ?>
                                    <tr>
                                        <td class="text-end" width="40%"><?= $key ?>:</td>
                                        <td width="60%"><strong><?= $value ?></strong></td>
                                    </tr>
                                <?php endforeach; ?>

                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--**********************************
            Content body end
        ***********************************-->
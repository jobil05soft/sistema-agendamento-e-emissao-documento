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
                        <div class="col-md-6 offset-md-3 col-sm-8 offset-sm-2 col-10 offset-1 text-dark">

                            <form action="?a=alterar_dados_pessoais_submit" method="post">

                                <div class="form-group">
                                    <label>Email:</label>
                                    <input type="email" maxlength="50" name="text_email" class="form-control" required value="<?= $dados_pessoais->email ?>">
                                </div>

                                <div class="form-group">
                                    <label>Nome completo:</label>
                                    <input type="text" maxlength="50" name="text_nome_completo" class="form-control" required value="<?= $dados_pessoais->nome ?>">
                                </div>

                                <div class="form-group">
                                    <label>sobrenome:</label>
                                    <input type="text" maxlength="50" name="text_sobrenome" class="form-control" required value="<?= $dados_pessoais->sobrenome ?>">
                                </div>

                                <div class="form-group">
                                    <label>Morada:</label>
                                    <input type="text" maxlength="50" name="text_morada" class="form-control" required value="<?= $dados_pessoais->comuna ?>">
                                </div>

                                <div class="form-group">
                                    <label>Telefone:</label>
                                    <input type="tel" maxlength="9" pattern="\d*" name="text_telefone" class="form-control" value="<?= $dados_pessoais->telefone ?>">
                                </div>

                                <div class="text-center my-4">
                                    <a href="?a=perfil" class="btn btn-primary btn-100">Cancelar</a>
                                    <input type="submit" value="Salvar" class="btn btn-primary btn-100">
                                </div>

                            </form>

                            <?php if (isset($_SESSION['erro'])): ?>
                                <div class="alert alert-danger text-center p-2">
                                    <?= $_SESSION['erro'] ?>
                                    <?php unset($_SESSION['erro']) ?>
                                </div>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--**********************************
            Content body end
        ***********************************-->
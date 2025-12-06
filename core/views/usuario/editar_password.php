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

                            <form action="?a=alterar_password_submit" method="post">

                                <div class="form-group">
                                    <label>Senha atual:</label>
                                    <input type="password" maxlength="30" name="text_senha_atual" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label>Nova senha:</label>
                                    <input type="password" maxlength="30" name="text_nova_senha" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label>Repetir nova senha:</label>
                                    <input type="password" maxlength="30" name="text_repetir_nova_senha" class="form-control" required>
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
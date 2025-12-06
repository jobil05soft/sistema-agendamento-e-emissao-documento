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
                            <h4>Adicionar Novo utilizador</h4>
                            <p class="mb-0">Formulário para adicionar novo adminstrador do sistema</p>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Apps</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Usuários</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Adicionar Utilizador</a></li>
                        </ol>
                    </div>
                </div>



                <div class="text-dark">
                    <?php if (isset($_SESSION['erro'])): ?>
                        <div class="mt-3 alert alert-danger text-center">
                            <?= $_SESSION['erro'] ?>
                            <?php unset($_SESSION['erro']); ?>
                        </div>
                    <?php endif; ?>
                    <form action="?a=cadastar_admin_submit" method="post" enctype="multipart/form-data" class="row">
                        <div class="col-xl-6 col-lg-6 col-md-6">

                            <div class="form-group">
                                <label><strong>Nome</strong></label>
                                <input type="text" class="form-control" name="nome">
                            </div>
                            <div class="form-group">
                                <label><strong>Sobrenome</strong></label>
                                <input type="text" class="form-control" name="sobrenome">
                            </div>

                            <div class="form-group">
                                <label><strong>Telefone</strong></label>
                                <div class="input-group">
                                    <span class="input-group-text">+244</span>
                                    <input type="tel" maxlength="9" pattern="\d*" class="form-control" name="telefone">
                                </div>
                            </div>


                            <!-- <div class="form-group">
                                <label><strong>Telefone</strong></label>
                                <div class="input-group">
                                    <span class="input-group-text">+244</span>
                                    <input type="tel" maxlength="9" pattern="\d*" class="form-control" name="telefone">
                                </div>
                            </div>
 -->

                            <div class="form-group">
                                <label><strong>Email</strong></label>
                                <input type="email" class="form-control" placeholder="hello@example.com" name="text_email">
                            </div>

                            <div class="form-group">
                                <label><strong>Endereço</strong></label>
                                <input type="text" class="form-control" name="endereco">
                            </div>

                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6">

                            <div class="form-group">
                                <label><strong>Password</strong></label>
                                <input type="password" class="form-control" placeholder="Password" name="text_senha_1">
                            </div>
                            <div class="form-group">
                                <label><strong>Repetir a Password</strong></label>
                                <input type="password" class="form-control" placeholder="Password" name="text_senha_2">
                            </div>

                            <div class="form-group">
                                <label><strong>Foto de Perfil</strong></label>
                                <input type="file" name="foto_perfil" accept="images/png">
                            </div>

                            <div class="form-group">
                                <label><strong>Tipo de Usuário</strong></label>
                                <select name="tipo_user" id="" class="form-control">
                                    <option value=""></option>
                                    <option value="admin">Admin</option>
                                    <option value="cliente">Cliente</option>
                                </select>
                            </div>



                        </div>

                        <div class="col-6 offset-3 my-3 text-center">
                            <button type="submit" class="btn btn-primary btn-block">Cadastrar</button>
                        </div>
                    </form>

                </div>

            </div>
        </div>
        <!--**********************************
            Content body end
        ***********************************-->
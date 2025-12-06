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
                            <h4>Adicionar Serviço</h4>
                            <p class="mb-0">Formulário para adicionar serviços</p>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Gerenciar</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Serviço</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Adicionar Serviço</a></li>
                        </ol>
                    </div>
                </div>



                <div class="row mb-0 pb-0">
                    <div class="col-xl-8 col-lg-8 col-md-8">
                        <form action="?a=editar_servico_submit" method="post">
                            <input type="hidden" name="id" value="<?= $servico->id_servico ?>">
                            <div class="form-group">
                                <label><strong>Serviço</strong></label>
                                <input type="text" class="form-control" placeholder="Nome do serviço" name="servico" value="<?= $servico->designacao ?>">
                            </div>
                            <div class="form-group">
                                <label><strong>Preço</strong></label>
                                <input type="number" class="form-control" placeholder="Preço" name="preco" value="<?= $servico->preco ?>">
                            </div>

                            

                            <div class="form-group">
                                <label><strong>Efeito / Fim</strong></label>
                                <input type="text" class="form-control" placeholder="Descrição" name="fim" value="<?= $servico->fins ?>">
                            </div>
                            <div class="form-group">
                                <label for=""><strong>Estado de Angendamento</strong></label>
                                <select name="status" id="" class="form-control">
                                    <option value="sim">Sim</option>
                                    <option value="nao">Não</option>
                                </select>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary btn-block">Salvar Alterações</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
        <!--**********************************
            Content body end
        ***********************************-->
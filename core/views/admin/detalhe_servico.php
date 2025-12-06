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
                            <h4> Detalhe do Serviço</h4>
                            <p class="mb-0">Mais detalhe sobre o serviço</p>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Gerenciar</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Serviços</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Detalhe do Serviço</a></li>
                        </ol>
                    </div>
                </div>



                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title"><?= $servico->designacao ?></h4>
                            </div>
                            <div class="card-body">
                                <p>Descrição: <i><?= $servico->descricao ?></i></p>
                                <p>Preço: <?= $servico->preco ?></p>
                                <p>Data: <?= date('m/d/Y', strtotime($servico->created_at)) ?></p>

                                <div>
                                    <a href="?a=editar_servico&id=<?=$servico->id_servico?>" class="btn btn-sm btn-primary">Editar</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Documentos Requisitados</h4>
                            </div>
                            <div class="card-body">
                                <form action="?a=adicionar_requisitos" method="post">
                                    <input type="hidden" name="id_servico" value="<?= $servico->id_servico ?>">
                                    <div class="form-group">
                                        <label><strong>Nome documento</strong></label>
                                        <input type="text" class="form-control" placeholder="Nome do serviço" name="documento">
                                    </div>
                                    <div class="my-2">
                                        <div class="">
                                            <label><strong>Obrigatório?</strong></label>
                                        </div>

                                        <select id="single-select" name="status">
                                            <option value="Y">Sim</option>
                                            <option value="N">Não</option>
                                        </select>
                                    </div>
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary btn-block">Guardar</button>
                                    </div>

                                    <div class="mt-3">

                                        <?php if (isset($_SESSION['mensagem'])): ?>
                                            <div class="alert alert-danger text-center">
                                                <?= $_SESSION['mensagem'] ?>
                                                <?php unset($_SESSION['mensagem']); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Todos Requisitos</h4>
                            </div>
                            <div class="card-body">

                                <?php if (!empty($requisitos)): ?>
                                    <table class="table">
                                        <thead class="">
                                            <tr>
                                                <th>Nome do documento</th>
                                                <th>Obrigatório</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($requisitos as $requito): ?>
                                                <tr>
                                                    <td><?= $requito->documento ?></td>
                                                    <td><?= $requito->obrigatorio ?></td>
                                                </tr>
                                            <?php endforeach ?>
                                        </tbody>
                                    </table>
                                <?php else: ?>
                                    <p>Não tem requisitos!....</p>
                                <?php endif ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--**********************************
            Content body end
        ***********************************-->
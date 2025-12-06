

<style>
    .link{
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
                            <h4>Emissão Documentos</h4>
                            <p class="mb-0">Lista de Todos documentos a serem processado</p>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Emissão Documentos</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Emissão Documentos</a></li>
                        </ol>
                    </div>
                </div>



                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row">


                                    <h4 class="card-title">Lista de Documentos</h4>


                                </div>

                            </div>
                            <div class="card-body">
                                <div class="row my-3">
                                    <div class="col">
                                        <a href="?a=lista_pedido_emissao" class="btn btn-primary btn-sm">Ver Todos</a>
                                    </div>
                                    <div class="col">
                                        <?php
                                        $f = '';
                                        if (isset($_GET['f'])) {
                                            $f = $_GET['f'];
                                        }
                                        ?>

                                        <div class="mb-3 row  text-dark">
                                            <label for="inputPassword" class="col-sm-4 text-end col-form-label">Escolher estado:</label>
                                            <div class="col-sm-8">
                                                <select id="combo-status" class="form-control" onchange="definir_filtro()">
                                                    <option value="" <?= $f == '' ? 'selected' : '' ?>></option>
                                                    <option value="pendente" <?= $f == 'pendente' ? 'selected' : '' ?>>Pendentes</option>
                                                    <option value="em_processamento" <?= $f == 'em_processamento' ? 'selected' : '' ?>>Em processamento</option>
                                                    <option value="enviada" <?= $f == 'enviada' ? 'selected' : '' ?>>Enviadas</option>
                                                    <option value="cancelada" <?= $f == 'cancelada' ? 'selected' : '' ?>>Canceladas</option>
                                                    <option value="concluido" <?= $f == 'concluida' ? 'selected' : '' ?>>Concluídas</option>
                                                </select>
                                            </div>
                                        </div>


                                    </div>
                                </div>

                                <?php if (empty($lista_pedidos)): ?>
                                    <p class="mb-0">Nenhum documento a ser processado</p>
                                <?php else: ?>

                                    <table id="tabela" class="table table-striped table-sm">
                                        <thead class="text-dark">
                                            <tr>
                                                <th>Data</th>
                                                <th>Codigo de Validação</th>
                                                <th class="text-start">Numero do Certificado</th>
                                                <th>Documento</th>
                                                <th>Status</th>
                                                <th>Detalhes</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-dark">
                                            <?php foreach ($lista_pedidos as $pedidos): ?>
                                                <tr>
                                                    <td><?= date('m/d/Y', strtotime($pedidos->created_at)) ?></td>
                                                    <td><?= $pedidos->codigo ?></td>
                                                    <td class="text-start"><?= $pedidos->numero_certificado ?></td>
                                                    <td><?= $pedidos->documento ?></td>
                                                    <td class="text-primary" style="text-decoration: underline;">
                                                        <strong><?= $pedidos->status ?></strong>
                                                    </td>

                                                    <td class="">
                                                        <a class="bold w-900 link" href="?a=detalhe_emissao&e=<?= \core\classes\Store::aesEncriptar($pedidos->id_emissao) ?>">Detalhes</a>
                                                    </td>
                                                </tr>
                                               
                                            <?php endforeach ?>
                                        </tbody>
                                    </table>
                                <?php endif; ?>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!--**********************************
            Content body end
        ***********************************-->


        <script>
            function definir_filtro() {
                var filtro = document.getElementById("combo-status").value;
                // reload da página com determinado filtro
                window.location.href = window.location.pathname + "?" + $.param({
                    'a': 'lista_pedido_emissao',
                    'f': filtro
                });
            }
        </script>
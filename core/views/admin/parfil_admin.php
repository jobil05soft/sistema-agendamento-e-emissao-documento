<style>
    .custom-upload {
        display: flex;
        flex-direction: column;
        align-items: center;
        cursor: pointer;
    }



    .custom-upload span {
        margin-top: 10px;
        font-size: 18px;
        color: #333;
    }

    .preview-image {
        max-width: 100%;
        max-height: 200px;
        width: auto;
        height: auto;
        object-fit: contain;
        margin-top: 10px;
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

                <div class="row">



                    <div class="col-xl-4">

                        <div class="card">
                            <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">


                                <?php if (empty($usuario['dados_pessoais']->foto)) : ?>
                                    <img src="../assets/img/foto/imagem-user.png" class="img-fluid" alt="Profile">
                                <?php else : ?>
                                    <img src="../assets/img/foto/<?= $usuario['dados_pessoais']->foto ?>" class="img-fluid m-0" alt="Profile">
                                <?php endif; ?>

                                <h2 class="mt-3 "><?= $usuario['dados_pessoais']->nome ?> <?= $usuario['dados_pessoais']->sobrenome  ?></h2>
                                <h3><?= ucfirst($usuario['dados_pessoais']->tipo_user) ?></h3>
                                <div class="social-links mt-2">
                                    <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
                                    <a href="#" class="whatsapp"><i class="bi bi-whatsapp"></i></a>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-8 col-xl-8">

                        <?php if (isset($_SESSION['erro'])): ?>
                            <div class="mt-3 alert alert-danger text-center">
                                <?= $_SESSION['erro'] ?>
                                <?php unset($_SESSION['erro']); ?>
                            </div>
                        <?php endif; ?>

                        <div class="card">
                            <div class="card-body">
                                <div class="profile-tab">
                                    <div class="custom-tab-1">
                                        <ul class="nav nav-tabs">

                                            <li class="nav-item">
                                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile-overview">Visão Geral</button>
                                            </li>

                                            <li class="nav-item"><a href="#about-me" data-toggle="tab"
                                                    class="nav-link">Editar Perfil</a>
                                            </li>
                                            <li class="nav-item"><a href="#profile-settings" data-toggle="tab"
                                                    class="nav-link">Alterar senha</a>
                                            </li>

                                            <li class="nav-item"><a href="#profile-foto" data-toggle="tab"
                                                    class="nav-link">Foto de Perfil</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content">



                                            <div class="tab-pane fade show active profile-overview" id="profile-overview">


                                                <h4 class="text-primary mt-3">Detalhe do Perfil</h4>


                                                <div class="row">
                                                    <div class="col-lg-3 col-md-4 label ">Nome Completo</div>
                                                    <div class="col-lg-9 col-md-8"><?= $usuario['dados_pessoais']->nome ?> <?= $usuario['dados_pessoais']->sobrenome ?></div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-lg-3 col-md-4 label">Email</div>
                                                    <div class="col-lg-9 col-md-8"><?= $usuario['dados_pessoais']->email ?></div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-lg-3 col-md-4 label">Telefone</div>
                                                    <div class="col-lg-9 col-md-8">
                                                        <?php if (empty($usuario['telefones'])): ?>
                                                            <span class="text-info">Não tem Telefone Registrado</span>
                                                        <?php else: ?>
                                                            <?php foreach ($usuario['telefones'] as $telefone): ?>
                                                                <?= $telefone->numero ?><br>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>



                                                <div class="row">
                                                    <div class="col-lg-3 col-md-4 label">Endereço</div>
                                                    <div class="col-lg-9 col-md-8">
                                                        <?= empty($usuario['dados_pessoais']->provincia) ? '' : ucfirst($usuario['dados_pessoais']->provincia) . ' - ' ?>
                                                        <?= empty($usuario['dados_pessoais']->municipio) ? '' : ucfirst($usuario['dados_pessoais']->municipio) . ' - ' ?>
                                                        <?= ucfirst($usuario['dados_pessoais']->comuna) ?>
                                                    </div>
                                                </div>




                                            </div>

                                            <div id="about-me" class="tab-pane fade ative">

                                                <div class="pt-3">
                                                    <div class="settings-form">
                                                        <h4 class="text-primary">Alterar Dados</h4>

                                                        <div class="row text-dark">

                                                            <div class="col-xl-6 col-lg-6 col-md-6">
                                                                <form action="?a=editar_admin_submit" method="post" enctype="multipart/form-data" class="row">

                                                                    <div class="form-group">
                                                                        <label><strong>Nome</strong></label>
                                                                        <input type="text" class="form-control" name="nome" value="<?= $usuario['dados_pessoais']->nome ?>">
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label><strong>Sobrenome</strong></label>
                                                                        <input type="text" class="form-control" name="sobrenome" value="<?= $usuario['dados_pessoais']->sobrenome ?>">
                                                                    </div>

                                                                    <div class="form-group">
                                                                        <label><strong>Email</strong></label>
                                                                        <input type="email" class="form-control" placeholder="hello@example.com" name="email" value="<?= $usuario['dados_pessoais']->email ?>">
                                                                    </div>

                                                                    <div class="form-group">
                                                                        <label><strong>Endereço</strong></label>
                                                                        <input type="text" class="form-control" name="endereco" value="<?= $usuario['dados_pessoais']->comuna ?>">
                                                                    </div>

                                                                    <button class="btn btn-primary" type="submit">Salvar</button>
                                                                </form>
                                                            </div>


                                                            <div class="col-xl-6 col-lg-6 col-md-6">

                                                                <form action="?a=editar_numero_admin" method="post">
                                                                    <div class="form-group">

                                                                        <?php if (empty($usuario['telefones'])): ?>
                                                                            <label><strong>Telefone</strong></label>
                                                                            <p>Não tem Telefone Registrado</p>
                                                                        <?php else: ?>
                                                                            <table class="table">
                                                                                <thead>
                                                                                    <tr class="text-center">
                                                                                        <th colspan="2">Telefone</th>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <th>Numero</th>
                                                                                        <th>Ação</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    <?php foreach ($usuario['telefones'] as $telefone): ?>
                                                                                        <tr>
                                                                                            <td><?= $telefone->numero ?></td>
                                                                                            <td>
                                                                                                <!-- Ícone de edição -->
                                                                                                <a href="#" onclick="editarEvento(<?= $telefone->id ?>)" data-bs-toggle="modal" data-bs-target="#modalEditarEvento">
                                                                                                    <i class="fas fa-edit"></i>
                                                                                                </a>
                                                                                                <a href="?a=delete_numero&id=<?= $telefone->id ?>"><i class="fas fa-trash text-danger"></i></a>


                                                                                            </td>
                                                                                        </tr>

                                                                                    <?php endforeach; ?>

                                                                                </tbody>
                                                                            </table>
                                                                        <?php endif; ?>

                                                                        <div class="text-end">
                                                                            <button type="button" class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#modalAddEvento">
                                                                                Novo Número
                                                                            </button>

                                                                        </div>

                                                                    </div>


                                                                </form>


                                                            </div>


                                                        </div>


                                                    </div>
                                                </div>

                                            </div>


                                            <div id="profile-settings" class="tab-pane fade">
                                                <div class="pt-3">
                                                    <div class="settings-form">
                                                        <h4 class="text-primary">Nova Passe</h4>
                                                        <form>
                                                            <div class="form-row">

                                                                <div class="form-group col-md-6">
                                                                    <label>Passe Antiga</label>
                                                                    <input type="password" placeholder="Password"
                                                                        class="form-control" name="senha_nova">
                                                                </div>
                                                                <div class="form-group col-md-6">
                                                                    <label>Nova Passe</label>
                                                                    <input type="password" placeholder="Password"
                                                                        class="form-control" name="senha_nova_1">
                                                                </div>
                                                                <div class="form-group col-md-6">
                                                                    <label>Repetir a nova Passe</label>
                                                                    <input type="password" placeholder="Password"
                                                                        name="senha_nova_2" class="form-control">
                                                                </div>
                                                            </div>

                                                            <button class="btn btn-primary" type="submit">Salvar</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                            <div id="profile-foto" class="tab-pane fade">
                                                <div class="card-body mt-4">
                                                    <form action="?a=atualizar_foto" method="post" enctype="multipart/form-data">

                                                        <div class="mb-3">
                                                            <div id="image-preview" class="image-preview"></div>
                                                            <button id="remove-image" class="remove-image btn btn-danger btn-sm mt-1" style="display: none;">Remover</button>
                                                            <label for="upload-input" class="custom-upload" style="cursor: pointer;">
                                                                <input type="file" name="file" id="upload-input" accept="image/*" style="display:none;">
                                                                <i class="fas fa-camera mt-2 text-primary"></i>
                                                                <span class="">Carregar uma imagem</span>
                                                            </label>
                                                        </div>
                                                        <button type="submit" class="btn btn-primary">Salvar</button>


                                                    </form>
                                                </div>
                                            </div>

                                            <!-- profile-foto -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>


            </div>
        </div>
        <!--**********************************
            Content body end
        ***********************************-->


        <!-- Modal Adicionar Evento -->
        <div class="modal fade" id="modalAddEvento" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title text-primary" id="exampleModalLabel">Novo Número</h5>
                    </div>
                    <div class="modal-body">
                        <div class="col-12 col-sm-12">
                            <form action="?a=novo_numero" method="post" class="row">

                                <div class="col-12 my-1 text-dark">
                                    <label for="nome" class="form-label"><strong>Numero</strong></label>
                                    <div class="input-group">

                                        <span class="input-group-text">+244</span>
                                        <input ttype="tel" maxlength="9" pattern="\d*" name="numero" class="form-control" placeholder="Numero de Telefone" required>
                                    </div>
                                </div>


                                <div class="mt-2">
                                    <button type="submit" class="btn btn-primary" value="">Gravar</button>
                                    <button type="reset" class="btn btn-secondary">Limpar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal para editar evento -->
        <div class="modal fade" id="modalEditarEvento" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title text-dark">Editar Numero</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Campos para edição das informações do evento -->
                        <input type="hidden" id="numeroId">
                        <div class="col-12 my-1 text-dark">
                            <label for="nome" class="form-label"><strong>Numero</strong></label>
                            <div class="input-group">

                                <span class="input-group-text">+244</span>
                                <input ttype="tel" maxlength="9" pattern="\d*" name="numero" class="form-control" placeholder="Numero de Telefone" required>
                            </div>
                        </div>


                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary" onclick="salvarEdicaoEvento()">Salvar</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.getElementById('upload-input').addEventListener('change', function(event) {
                var file = event.target.files[0];
                var reader = new FileReader();
                var imagePreview = document.getElementById('image-preview');
                var removeButton = document.getElementById('remove-image');

                reader.onload = function(event) {
                    var imageUrl = event.target.result;
                    var imageElement = document.createElement('img');
                    imageElement.src = imageUrl;
                    imageElement.classList.add('preview-image');
                    imagePreview.innerHTML = '';
                    imagePreview.appendChild(imageElement);
                    removeButton.style.display = 'block';
                };

                reader.readAsDataURL(file);
            });

            document.getElementById('remove-image').addEventListener('click', function() {
                var imagePreview = document.getElementById('image-preview');
                var removeButton = document.getElementById('remove-image');
                imagePreview.innerHTML = '';
                removeButton.style.display = 'none';
            });


            // buscar os dados do evento
            function editarEvento(eventoId) {
                // Fazendo uma requisição AJAX para obter os detalhes do evento com o ID fornecido
                $.ajax({
                    url: '?a=buscar_numero', // URL do script PHP que obtém os detalhes do evento
                    method: 'GET',
                    data: {
                        id: eventoId
                    }, // Passando o ID do evento como parâmetro
                    dataType: 'json', // Especificando que os dados esperados são JSON
                    success: function(response) {
                        // Callback de sucesso da requisição AJAX
                        // Preencher os campos do modal com os detalhes do evento
                        $('#numero').val(response.numero);
                        // Outros campos e detalhes do evento podem ser preenchidos da mesma forma
                    },
                    error: function(xhr, status, error) {
                        // Callback de erro da requisição AJAX
                        console.error(xhr.responseText); // Exibir mensagem de erro no console
                        alert('Erro ao obter os detalhes do evento.'); // Exibir uma mensagem de erro para o usuário
                    }
                });

                // definir o ID do evento
                $('#numeroId').val(eventoId);
            }

            // editar o estado
            function salvarEdicaoEvento() {
                // lógica para salvar as edições do evento

                // Recupere os valores dos campos do modal usando
                var numeroId = $('#numeroId').val();
                var numero = $('#numero').val();
                // Suponha que haja outros campos do evento que você precise obter

                // Criar um objeto com os dados do evento
                var dados = {
                    id: numeroId,
                    numero: numero
                };

                // Enviar os dados do evento para o servidor via AJAX
                $.ajax({
                    url: '?a=editar_numero_admin',
                    method: 'POST',
                    data: dados,
                    dataType: 'json',
                    success: function(response) {
                        // Callback de sucesso da requisição AJAX
                        window.location.href = '?a=perfil_admin';
                        $('#modalEditarEvento').modal('hide'); // Fechar o modal após o sucesso
                    },
                    error: function(xhr, status, error) {
                        // Callback de erro da requisição AJAX
                        console.error(xhr.responseText);
                        alert('Erro ao salvar o evento. Por favor, tente novamente mais tarde.');
                    }
                });
            }
        </script>
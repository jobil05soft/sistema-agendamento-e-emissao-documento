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

                <div class="card">
                    <div class="container-fluid mt-3">
                        <div class="row my-3">
                            <div class="col text-center">
                                <a href="?a=alterar_dados_pessoais" class="btn btn-primary m-1"><i class="fas fa-edit"></i> Alterar dados pessoais</a>
                                <a href="?a=alterar_password" class="btn btn-primary m-1"><i class="fas fa-key"></i> Alterar a password</a>
                                <a href="?a=actualizar_foto" class="btn btn-primary m-1"><i class="far fa-list-alt"></i>Actualizar Foto</a>

                            </div>
                        </div>
                    </div>

                    <div class="container">
                        <div class="row">
                            <div class="col-md-6 offset-md-3 col-sm-8 offset-sm-2 col-10 offset-1 text-dark">

                                <div class="card-body">
                                    <form action="?a=atualizar_foto_submit" method="post" enctype="multipart/form-data">

                                        <div class="mb-3">
                                            <div id="image-preview" class="image-preview"></div>
                                            <button id="remove-image" class="remove-image btn btn-danger btn-sm mt-1" style="display: none;">Remover</button>
                                            <label for="upload-input" class="custom-upload" style="cursor: pointer;">
                                                <input type="file" name="file" id="upload-input" accept="image/*" style="display:none;">
                                                <i class="fas fa-camera mt-2 text-primary"></i>
                                                <span class="">Carregar uma imagem</span>
                                            </label>
                                        </div>
                                        <div class="text-center">
                                            
                                            <button type="submit" class="btn btn-primary">Salvar</button>
                                        </div>


                                    </form>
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
        </script>
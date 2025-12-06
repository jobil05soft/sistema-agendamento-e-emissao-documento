<?php

use core\classes\Store;

// carrega todas as classes do projeto
require_once('vendor/autoload.php');

// carrega o sistema de rotas
require_once('core/rotas.php');

Store::redirect('inicio');
?>
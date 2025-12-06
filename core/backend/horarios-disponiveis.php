<?php
header('Content-Type: application/json');


// ligar à base de dados
$ligacao = new PDO(
    'mysql:'.
    'host=localhost;'.
    'dbname=db_sao;'.
    'charset=utf8',
    'root',
    '',
    array(PDO::ATTR_PERSISTENT => true)
);


$sql = "
    SELECT DISTINCT data 
    FROM tb_horarios 
    WHERE data >= CURDATE()
    ORDER BY data
";

$executar = $ligacao->prepare($sql);
$executar->execute();
$resultados = $executar->fetchAll(PDO::FETCH_CLASS);

$datasDisponiveis = [];

foreach ($resultados as $row) {
    $datasDisponiveis[] = [
        'title' => 'Disponível',
        'start' => $row->data
    ];
}


echo json_encode($datasDisponiveis);


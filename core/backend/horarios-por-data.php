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

$data = $_GET['data'] ?? null;

$parametro = [':data' => $data];

$sql = "
    SELECT h.id_hora, h.hora, h.capacidade, COUNT(a.tb_horarios_id) AS agendados
    FROM tb_horarios h
    LEFT JOIN tb_agendamento a ON h.id_hora = a.tb_horarios_id
    WHERE h.data = :data and data >= CURDATE()
    GROUP BY h.id_hora, h.hora, h.capacidade
    HAVING (h.capacidade - COUNT(a.tb_horarios_id)) > 0
    ORDER BY h.hora
";

$executar = $ligacao->prepare($sql);
$executar->execute($parametro);
$horarios = $executar->fetchAll(PDO::FETCH_CLASS);

// echo '<pre>';
// print_r($horarios);
echo json_encode($horarios);


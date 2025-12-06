<?php
header('Content-Type: application/json');

require 'Database.php';
$basedados = new Database();

$data = $_GET['data'] ?? null;

$sql = "
    SELECT h.id_horario, h.hora, h.capacidade, COUNT(a.horario_id) AS agendados
    FROM tb_horarios h
    LEFT JOIN tb_agendamento a ON h.id_horario = a.horario_id
    WHERE h.data = ?
    GROUP BY h.id_horario, h.hora, h.capacidade
    HAVING (h.capacidade - COUNT(a.horario_id)) > 0
    ORDER BY h.hora
";

$horarios = $basedados->select($sql, [$data]);
echo json_encode($horarios);

<?php
$num1 = $_GET['num1'] ?? 0;
$num2 = $_GET['num2'] ?? 0;
$operacao = $_GET['operacao'] ?? 'somar';

$url = "http://localhost:8080/$operacao?a=$num1&b=$num2";

$resposta = file_get_contents($url);

if ($resposta === false) {
    die("Erro ao acessar a API Spring Boot.");
}

header("Location: resultado.php?resposta=" . urlencode($resposta));
exit;

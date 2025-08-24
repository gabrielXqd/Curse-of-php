<?php

// conexão com banco 
$host = "localhost";
$user = "root";
$pass = "5461"; // senha do workbench aluno
$db = "sistem_cry";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["erro" => "Falha na conexão: " . $conn->connect_error], JSON_UNESCAPED_UNICODE);
    exit();
}
?>
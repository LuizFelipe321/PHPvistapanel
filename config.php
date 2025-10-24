<?php
$servername = "sql309.byetcluster.com";  // geralmente localhost em hospedagens gratuitas
$username = "if0_40241065";  // seu usuário do banco (geralmente aparece no VistaPanel)
$password = "1LjgipstBY";    // sua senha do banco
$dbname = "if0_40241065_oi";      // nome do banco de dados criado

// Criar conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Checar conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>

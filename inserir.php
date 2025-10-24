<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $sobrenome = $_POST['sobrenome'];
    $email = $_POST['email'];
    $data_nascimento = $_POST['data_nascimento'];
    $senha = $_POST['senha']; // aqui você deve usar hash na prática!

    // Preparar e executar o INSERT
    $sql = $conn->prepare("INSERT INTO oi (nome, sobrenome, email, data_nascimento, senha) VALUES (?, ?, ?, ?, ?)");
    $sql->bind_param("sssss", $nome, $sobrenome, $email, $data_nascimento, $senha);

    if ($sql->execute()) {
        echo "Registro inserido com sucesso!";
    } else {
        echo "Erro: " . $sql->error;
    }

    $sql->close();
    $conn->close();
} else {
    echo "Método inválido.";
}
?>

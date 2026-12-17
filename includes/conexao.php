<?php
// Conexão com o banco de dados (XAMPP: usuário root, sem senha)
$host    = "localhost";
$usuario = "root";
$senha   = "";
$banco   = "hyper_level";

// Faz o PHP lançar exceção quando der erro no MySQL
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $usuario, $senha, $banco);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Não foi possível conectar ao banco de dados. Verifique se o MySQL do XAMPP está ligado.");
}
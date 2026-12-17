<?php
require 'includes/auth.php';
exigeLogin();
require 'includes/conexao.php';

// Só aceita exclusão vinda do formulário do modal (método POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    if ($id > 0) {
        try {
            $stmt = $conn->prepare("DELETE FROM jogos WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $_SESSION['msg'] = ['tipo' => 'success', 'texto' => 'Jogo excluído com sucesso!'];
            } else {
                $_SESSION['msg'] = ['tipo' => 'warning', 'texto' => 'Esse jogo não existe mais.'];
            }
        } catch (mysqli_sql_exception $e) {
            $_SESSION['msg'] = ['tipo' => 'danger', 'texto' => 'Erro ao excluir o jogo.'];
        }
    }
}

header("Location: jogos.php");
exit;
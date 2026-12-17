<?php
// Inicia a sessão e define a função que protege as páginas
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function exigeLogin() {
    // Evita que o navegador guarde a página (o botão "voltar" não mostra nada após o logout)
    header("Cache-Control: no-store, no-cache, must-revalidate");
    header("Pragma: no-cache");

    if (!isset($_SESSION['usuario_id'])) {
        header("Location: login.php");
        exit;
    }
}
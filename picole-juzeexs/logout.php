<?php
if(!isset($_SESSION)) {
    session_start();
}

// 1. Limpa as variáveis da sessão
session_unset();

// 2. Destrói a sessão (o "reset" que você pediu)
session_destroy();

// 3. Manda de volta para o Login
header("Location: login.php");
exit;
?>
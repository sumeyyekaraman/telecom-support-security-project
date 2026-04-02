<?php
// Código com vulnerabilidades  
session_start();

// Logout inadequado - apenas destrói a sessão PHP
// Não invalida tokens ou verifica sessões activas na BD
session_destroy();

header('Location: login.php');
exit();
?>
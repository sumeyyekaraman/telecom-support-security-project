<?php
// Logout adequado
require_once 'db.php';

// CORREÇÃO: Logout completo e seguro
if (isset($_SESSION['user_id'])) {
    $session_id = session_id();
    
    // Remover sessão da base de dados
    $stmt = mysqli_prepare($conn, "DELETE FROM active_sessions WHERE session_id = ?");
    mysqli_stmt_bind_param($stmt, "s", $session_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    // Limpar todas as variáveis de sessão
    $_SESSION = array();
    
    // Destruir o cookie de sessão
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time()-3600, '/');
    }
    
    // Destruir a sessão
    session_destroy();
}

// Redirecionar para login
header('Location: login.php');
exit();
?>
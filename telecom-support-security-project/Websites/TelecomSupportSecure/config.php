<?php
// Ficheiro de configuração EXTERNO

// Configuração da Base de Dados
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'telecom_support_secure');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

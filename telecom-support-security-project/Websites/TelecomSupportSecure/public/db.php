<?php
//ligação à base de dados

$config_path = realpath(__DIR__ . '/../config.php');

if ($config_path === false) {
    die('Ficheiro de configuração não encontrado.');
}

require_once $config_path;

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die('Erro de ligação à base de dados.');
}

mysqli_set_charset($conn, 'utf8mb4');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

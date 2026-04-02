<?php
// Código com vulnerabilidades  

// Configuração da base de dados
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'telecom_support';

// Conexão à base de dados
$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Erro de conexão: " . mysqli_connect_error());
}

// Iniciar sessão PHP
session_start();
?>
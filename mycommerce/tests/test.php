<?php
$host = 127.0.0.1; // cambiar cuando se suba al servidor
$dbname = "u322483022_myStore";
$username = "u322483022_myStore";
$password = "TU_PASSWORD"; 
$port = 3306;

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Conexión exitosa a la base de datos '$dbname' en $host";
} catch (PDOException $e) {
    echo "Error al conectar: " . $e->getMessage();
}

<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "lanchonete2026";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $erro) {
    die("Erro na conexão: " . $erro->getMessage());
}
?>

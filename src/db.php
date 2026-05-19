<?php

$host = getenv("DB_HOST");
$dbname = getenv("DB_DATABASE");
$user = getenv("DB_USER");
$password = getenv("DB_PASSWORD");

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname",
        $user,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    echo "Conectado com sucesso!";
} catch (PDOException $e) {
    die("Erro: " . $e->getMessage());
}
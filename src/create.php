<?php

require 'db.php';

$name = $_POST['name'];
$last_name = $_POST['last_name'];
$street = $_POST['street'];

$sql = "INSERT INTO users (name, last_name, street)
        VALUES (:name, :last_name, :street)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    'name' => $name,
    'last_name' => $last_name,
    'street' => $street,
]);

echo "Usuário salvo!";
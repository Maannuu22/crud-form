<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];

    try {
        $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email) VALUES (:nombre, :email)");
        $stmt->execute(['nombre' => $nombre, 'email' => $email]);
        header('Location: index.php'); // Redirige de nuevo al index después de crear
        exit();
    } catch (\PDOException $e) {
        echo "Error al crear el usuario: " . $e->getMessage();
    }
}
?>
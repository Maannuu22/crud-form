<?php
require 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = :id");
        $stmt->execute(['id' => $id]);
        header('Location: index.php'); // Redirige de nuevo al index después de eliminar
        exit();
    } catch (\PDOException $e) {
        echo "Error al eliminar el usuario: " . $e->getMessage();
    }
} else {
    header('Location: index.php'); // Si no hay ID, redirige al index
    exit();
}
?>
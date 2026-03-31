<?php
require 'config.php';

$user = null;
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
    } catch (\PDOException $e) {
        echo "Error al cargar el usuario para editar: " . $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];

    try {
        $stmt = $pdo->prepare("UPDATE usuarios SET nombre = :nombre, email = :email WHERE id = :id");
        $stmt->execute(['nombre' => $nombre, 'email' => $email, 'id' => $id]);
        header('Location: index.php'); // Redirige de nuevo al index después de actualizar
        exit();
    } catch (\PDOException $e) {
        echo "Error al actualizar el usuario: " . $e->getMessage();
    }
}

if (!$user):
    echo "<p>Usuario no encontrado.</p>";
    exit();
endif;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 600px; margin: auto; }
        h1 { text-align: center; }
        form { margin-bottom: 20px; padding: 15px; border: 1px solid #ccc; border-radius: 5px; }
        form label { display: block; margin-bottom: 5px; }
        form input[type="text"], form input[type="email"] { width: calc(100% - 22px); padding: 8px; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 4px; }
        form input[type="submit"] { background-color: #008CBA; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        form input[type="submit"]:hover { background-color: #007bb5; }
        a { display: block; text-align: center; margin-top: 10px; color: #4CAF50; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Editar Usuario</h1>
        <form action="update.php" method="POST">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($user['id']); ?>">

            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($user['nombre']); ?>" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

            <input type="submit" value="Actualizar Usuario">
        </form>
        <a href="index.php">Volver a la lista de usuarios</a>
    </div>
</body>
</html>
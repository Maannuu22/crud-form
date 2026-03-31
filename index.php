<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Básico</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 800px; margin: auto; }
        h1, h2 { text-align: center; }
        form { margin-bottom: 20px; padding: 15px; border: 1px solid #ccc; border-radius: 5px; }
        form label { display: block; margin-bottom: 5px; }
        form input[type="text"], form input[type="email"] { width: calc(100% - 22px); padding: 8px; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 4px; }
        form input[type="submit"] { background-color: #4CAF50; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        form input[type="submit"]:hover { background-color: #45a049; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .actions a { text-decoration: none; padding: 5px 10px; margin-right: 5px; border-radius: 3px; }
        .actions a.edit { background-color: #008CBA; color: white; }
        .actions a.delete { background-color: #f44336; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Gestión de Usuarios</h1>

        <h2>Crear Nuevo Usuario</h2>
        <form action="create.php" method="POST">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <input type="submit" value="Crear Usuario">
        </form>

        <h2>Lista de Usuarios</h2>
        <div id="users-table">
            <!-- Los usuarios se cargarán aquí desde read.php -->
            <?php include 'read.php'; ?>
        </div>
    </div>

    <script>
        // Pequeño script para recargar la tabla de usuarios después de una operación CRUD
        // Esto es una simplificación, para una aplicación real se usaría AJAX
        function refreshUsers() {
            // Recarga la sección de la tabla de usuarios
            fetch('read.php')
                .then(response => response.text())
                .then(data => {
                    document.getElementById('users-table').innerHTML = data;
                });
        }

        // Puedes llamar a refreshUsers() después de una operación de CREATE, UPDATE o DELETE
        // Por ahora, se recargará al cargar la página.
        // En un enfoque AJAX, no necesitarías recargar toda la página.
    </script>
</body>
</html>
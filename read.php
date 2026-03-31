<?php
require 'config.php';

try {
    $stmt = $pdo->query("SELECT * FROM usuarios ORDER BY id DESC");
    $users = $stmt->fetchAll();
} catch (\PDOException $e) {
    echo "Error al cargar los usuarios: " . $e->getMessage();
    $users = []; // Asegura que $users sea un array vacío si hay un error
}
?>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($users) > 0): ?>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo htmlspecialchars($user['id']); ?></td>
                    <td><?php echo htmlspecialchars($user['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td class="actions">
                        <a href="update.php?id=<?php echo $user['id']; ?>" class="edit">Editar</a>
                        <a href="delete.php?id=<?php echo $user['id']; ?>" class="delete" onclick="return confirm('¿Estás seguro de que quieres eliminar este usuario?');">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">No hay usuarios registrados.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
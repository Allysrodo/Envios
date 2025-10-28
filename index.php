<?php
include 'config.php';

// Obtener todos los envíos
$result = $conn->query("SELECT * FROM envios");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Envíos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>📦 Sistema de Envíos</h1>

    <a href="crear.php" class="boton">➕ Nuevo envío</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Destinatario</th>
            <th>Dirección</th>
            <th>Descripción</th>
            <th>Acciones</th>
        </tr>
        <?php while ($fila = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $fila['id'] ?></td>
            <td><?= htmlspecialchars($fila['destinatario']) ?></td>
            <td><?= htmlspecialchars($fila['direccion']) ?></td>
            <td><?= htmlspecialchars($fila['descripcion']) ?></td>
            <td>
                <a href="editar.php?id=<?= $fila['id'] ?>">✏️ Editar</a> |
                <a href="eliminar.php?id=<?= $fila['id'] ?>" onclick="return confirm('¿Eliminar este envío?')">🗑️ Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>

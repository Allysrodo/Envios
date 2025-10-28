<?php
include 'config.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM envios WHERE id=$id");
$envio = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $destinatario = $_POST['destinatario'];
    $direccion = $_POST['direccion'];
    $descripcion = $_POST['descripcion'];

    $sql = "UPDATE envios SET destinatario='$destinatario', direccion='$direccion', descripcion='$descripcion' WHERE id=$id";
    $conn->query($sql);

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Envío</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Editar Envío</h1>
    <form method="POST">
        <label>Destinatario:</label>
        <input type="text" name="destinatario" value="<?= $envio['destinatario'] ?>" required>

        <label>Dirección:</label>
        <input type="text" name="direccion" value="<?= $envio['direccion'] ?>" required>

        <label>Descripción:</label>
        <textarea name="descripcion"><?= $envio['descripcion'] ?></textarea>

        <button type="submit">Actualizar</button>
        <a href="index.php">Cancelar</a>
    </form>
</body>
</html>

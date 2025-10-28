<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $destinatario = $_POST['destinatario'];
    $direccion = $_POST['direccion'];
    $descripcion = $_POST['descripcion'];

    $sql = "INSERT INTO envios (destinatario, direccion, descripcion) 
            VALUES ('$destinatario', '$direccion', '$descripcion')";
    $conn->query($sql);

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Envío</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Nuevo Envío</h1>
    <form method="POST">
        <label>Destinatario:</label>
        <input type="text" name="destinatario" required>

        <label>Dirección:</label>
        <input type="text" name="direccion" required>

        <label>Descripción:</label>
        <textarea name="descripcion"></textarea>

        <button type="submit">Guardar</button>
        <a href="index.php">Cancelar</a>
    </form>
</body>
</html>

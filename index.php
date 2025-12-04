<?php
include 'conexion.php';

// Inserción de nuevo cliente usando POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') 
{
    // Tomamos los valores del formulario, valores por defecto vacíos para evitar errores
    $name = $_POST['name'] ?? '';
    $address = $_POST['address'] ?? '';
    $telf = $_POST['telf'] ?? '';
    $description = $_POST['description'] ?? '';
    $type = $_POST['type'] ?? '';

    // Consulta preparada para evitar inyección SQL
    $stmt = $pdo->prepare("INSERT INTO TEST_CLIENTS (NAME, ADDRESS, DESCRIPTION, TELF, TYPE) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$name, $address, $description, $telf, $type]);

    // Redirige a la lista de clientes para evitar reenvío del formulario
    header("Location: index.php");
    exit;
}

// Recuperamos la lista de clientes para mostrar en la tabla
$stmt = $pdo->query("SELECT ID, NAME, ADDRESS, TELF, TYPE FROM TEST_CLIENTS");
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Listado de Clientes</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<h1>Clientes</h1>

<!-- Formulario simple de inserción -->
<form action="index.php" method="post" id="formCliente">
    <input type="text" name="name" placeholder="Nombre">
    <input type="text" name="address" placeholder="Dirección">
    <input type="text" name="telf" placeholder="Teléfono">
    <input type="text" name="description" placeholder="Descripción">
    <input type="text" name="type" placeholder="Tipo (P/N)">
    <button type="submit">Agregar</button>
</form>

<!-- Tabla de clientes -->
<table border="1">
    <tr>
        <th>Nombre</th>
        <th>Dirección</th>
        <th>Teléfono</th>
        <th>Tipo</th>
    </tr>
    <?php foreach($clientes as $cliente): ?>
    <tr>
        <!-- Enlazamos el nombre al detalle del cliente -->
        <td><a href="detalle.php?id=<?= $cliente['ID'] ?>"><?= htmlspecialchars($cliente['NAME']) ?></a></td>
        
        <td><?= htmlspecialchars($cliente['ADDRESS']) ?></td>
        <td><?= htmlspecialchars($cliente['TELF']) ?></td>

        <!-- Destacamos en negrita los clientes Premium y muestra Normal para los demás -->
        <td><?= $cliente['TYPE'] === 'P' ? '<strong>Premium</strong>' : 'Normal' ?></td> 
    </tr>
    <?php endforeach; ?>
</table>

<!-- Validación del formulario vía JS -->
<script src="js/validacion.js"></script>
</body>
</html>

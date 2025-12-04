<?php
include 'conexion.php'; // Traemos la conexión PDO preconfigurada

$id = $_GET['id'] ?? 0; // Recuperamos el ID del cliente; 0 si no se pasa
$stmt = $pdo->prepare("SELECT * FROM TEST_CLIENTS WHERE ID = ?"); // Consulta preparada para evitar inyección SQL
$stmt->execute([$id]);
$cliente = $stmt->fetch(PDO::FETCH_ASSOC); // Obtenemos el cliente como array asociativo

if (!$cliente) die("Cliente no encontrado"); // Terminamos el script si no existe el cliente
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detalle de Cliente</title>
</head>
<body>
<h1>Detalle de Cliente</h1>
<p><strong>Nombre:</strong> <?= htmlspecialchars($cliente['NAME']) ?></p>
<p><strong>Dirección:</strong> <?= htmlspecialchars($cliente['ADDRESS']) ?></p>
<p><strong>Teléfono:</strong> <?= htmlspecialchars($cliente['TELF']) ?></p>
<p><strong>Descripción:</strong> <?= htmlspecialchars($cliente['DESCRIPTION']) ?></p>
<p><strong>Tipo:</strong> <?= $cliente['TYPE']==='P'?'Premium':'Normal' ?></p>
<a href="index.php">Volver al listado</a>
</body>
</html>

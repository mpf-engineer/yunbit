<?php
$host = "localhost";
$db   = "pruebas_practicas";
$user = "pruebajr";
$pass = "pruebajr";

try 
{
    // Con PDO podemos manejar errores usando excepciones y nos desacopla de un motor específico de bd
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);

    // Configuramos el modo de errores del objeto PDO para que cualquier error de la base de datos se trate como excepción
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // Si hay fallo, se captura la excepción y se muestra su mensaje asociado
    die("Error de conexión: " . $e->getMessage());
}
?>

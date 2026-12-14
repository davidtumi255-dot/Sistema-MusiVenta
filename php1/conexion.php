<?php
// Conexión a la base de datos "ventas" (MySQL con PDO)
$host = 'localhost';
$db   = 'ventas';
$user = 'root';   // usuario por defecto de XAMPP
$pass = '';       // clave por defecto de XAMPP (vacía)

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('No se pudo conectar a la base de datos. Revisa conexion.php');
}

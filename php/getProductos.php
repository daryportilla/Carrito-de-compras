<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/conexion.php";

$sql = "SELECT * FROM productos";
$result = $conn->query($sql);

$productos = [];
while($row = $result->fetch_assoc()) {
    $productos[] = $row;
}

echo json_encode($productos);
?>

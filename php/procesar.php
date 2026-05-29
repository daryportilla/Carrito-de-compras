<?php
// Recibir datos del carrito
$data = json_decode(file_get_contents("php://input"), true);

$carrito = $data["carrito"];
$total = $data["total"];

// Simulación de pasarela de pago gratuita
if($total > 0){
    echo "Pago exitoso. Total: $" . $total;
} else {
    echo "El carrito está vacío.";
}
?>

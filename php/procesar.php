<?php
include "conexion.php";

$data = json_decode(file_get_contents("php://input"), true);
$carrito = $data["carrito"];
$total   = $data["total"];

if($total > 0){
    foreach($carrito as $item){
        $nombre = $conn->real_escape_string($item["nombre"]);
        $precio = $conn->real_escape_string($item["precio"]);
        $conn->query("INSERT INTO compras (producto, precio) VALUES ('$nombre', '$precio')");
    }

    // Guardar en XML
    $xmlFile = "../xml/compras.xml";
    if(!file_exists($xmlFile)){
        $xml = new DOMDocument("1.0", "UTF-8");
        $root = $xml->createElement("compras");
        $xml->appendChild($root);
        $xml->save($xmlFile);
    }

    $xml = new DOMDocument();
    $xml->load($xmlFile);
    $root = $xml->getElementsByTagName("compras")->item(0);

    foreach($carrito as $item){
        $compra = $xml->createElement("compra");
        $compra->appendChild($xml->createElement("producto", $item["nombre"]));
        $compra->appendChild($xml->createElement("precio", $item["precio"]));
        $compra->appendChild($xml->createElement("fecha", date("Y-m-d")));
        $root->appendChild($compra);
    }

    $xml->save($xmlFile);

    echo "Compra registrada. Total: $" . $total;
} else {
    echo "El carrito está vacío.";
}
?>
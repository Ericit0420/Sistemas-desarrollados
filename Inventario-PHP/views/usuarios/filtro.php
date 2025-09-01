<?php
require '../../includes/_db.php';

$sql = "SELECT * FROM registro_suma WHERE 1 = 1";

if (!empty($_GET['codigo_operacion'])) {
    $codigo_operacion = $_GET['codigo_operacion'];
    $sql .= " AND id = '$codigo_operacion'";
}

if (!empty($_GET['id_producto'])) {
    $id_producto = $_GET['id_producto'];
    $sql .= " AND idproducto = '$id_producto'";
}

if (!empty($_GET['proveedor'])) {
    $proveedor = $_GET['proveedor'];
    $sql .= " AND proveedor = '$proveedor'";
}


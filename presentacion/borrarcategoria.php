<?php
require_once '../logica/LCategoria.php';

if(isset($_GET['idcate'])){
    $id = $_GET['idcate'];
    $log = new LCategoria();
    $log->eliminar($id);
    header("Location: cargarcategorias.php");
    exit;
} else {
    echo "No se recibió ID";
}
?>

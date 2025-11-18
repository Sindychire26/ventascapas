<?php
require_once '../logica/LCliente.php';

if(isset($_GET['idcli']) && !empty($_GET['idcli'])){
    $id = $_GET['idcli'];

    $log = new LCliente();
    $log->eliminar($id);

    header("Location: cargarcliente.php");
    exit;
} else {
    echo "<h3 style='color:red;'>No se recibió ID.</h3>";
    echo "<a href='cargarcliente.php'>Volver</a>";
}
?>

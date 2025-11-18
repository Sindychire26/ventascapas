<!DOCTYPE html>
<html>
<head>
    <title>Modificar Clientes</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
<h1>Modificar Cliente</h1>
<hr>

<form action="" method="post">
    <input type="number" name="txtId" placeholder="Ingrese ID de familia" required><br>
    <input type="text" name="txtNom" placeholder="Nuevo Nombre" required><br>
    <input type="text" name="txtApe" placeholder="Nuevo Apellido" required><br>
    <input type="text" name="txtDni" placeholder="Nuevo DNI" maxlength="8" required><br><br>
    <input type="submit" value="Modificar">
</form>

</body>
</html>

<?php
require_once '../entidades/Cliente.php';
require_once '../interfaces/ICliente.php';
require_once '../logica/LCliente.php';

if ($_POST) {
    $cli = new Cliente();
    $cli->setIdCliente($_POST['txtId']);
    $cli->setNombres($_POST['txtNom']);
    $cli->setApellidos($_POST['txtApe']);
    $cli->setDni($_POST['txtDni']);

    $log = new LCliente();
    $log->actualizar($cli);

    header("Location: cargarcliente.php");
    exit;
}
?>

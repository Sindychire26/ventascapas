<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/estilos.css">
    <title>Agregar Cliente</title>
</head>
<body>
    <div>
        <h1>Inserción de Clientes</h1>
        <hr>

        <form action="" method="post">
            <input type="text" name="txtNom" placeholder="Ingrese Nombres" required>
            <input type="text" name="txtApe" placeholder="Ingrese Apellidos" required>
            <input type="text" name="txtDni" placeholder="Ingrese DNI" maxlength="8" required>
            <br><br>
            <input type="submit" value="Guardar">
        </form>
    </div>
</body>
</html>

<?php
    require_once '../entidades/Cliente.php';
    require_once '../interfaces/ICliente.php';
    require_once '../logica/LCliente.php';

    if($_POST){
        $nombre = trim($_POST['txtNom']);
        $apellido = trim($_POST['txtApe']);
        $dni = trim($_POST['txtDni']);

        if($nombre != "" && $apellido != "" && $dni != ""){
            $cli = new Cliente();
            $cli->setNombres($nombre);
            $cli->setApellidos($apellido);
            $cli->setDni($dni);

            $log = new LCliente();
            $log->guardar($cli);

            header("Location: cargarcliente.php");
            exit;
        } else {
            echo "<p style='color:red;'>Complete todos los campos.</p>";
        }
    }
?>

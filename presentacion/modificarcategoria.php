<!DOCTYPE html>
<html>
<head>
    <title>Modificar Categoria</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
<h1>Modificar Categoria</h1>
<hr>

<form action="" method="post">
    <input type="number" name="txtId" placeholder="Ingrese ID de categoria" required><br>
    <input type="text" name="txtNom" placeholder="Nuevo Nombre" required><br>
    <input type="text" name="txtDes" placeholder="Nueva Id Familia" required><br><br>
    <input type="submit" value="Modificar">
</form>

</body>
</html>
<?php
require_once '../entidades/Categoria.php';
require_once '../interfaces/ICategoria.php';
require_once '../logica/Lcategoria.php';

if ($_POST) {
    $cate = new categoria();
    $cate->setIdCategoria($_POST['txtId']);
    $cate->setNombre($_POST['txtNom']);
    $cate->setIdFamilia($_POST['txtIdfa']);

    $log = new LCategoria();
    $log->actualizar($cate);

    header("Location: cargarcategorias.php");
    exit;
}
?>

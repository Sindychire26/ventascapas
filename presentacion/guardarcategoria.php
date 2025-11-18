<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/estilos.css">
    <title>Document</title>
</head>
<body>
    <div>
        <h1>Inserción de Categorias</h1>
        <hr>
        <form action="" method="post">
            <input type="text" name="txtNom" placeHolder="Ingrese Nombre">
            <input type="text" name="txtDes" placeHolder="Ingrese IdFamilia">
            <br>
            <input type="submit" value="Guardar">
        </form>
    </div>
</body>
</html>

<?php
    require_once '../entidades/Categoria.php';
    require_once '../interfaces/ICategoria.php';
    require_once '../logica/LCategoria.php';
    if($_POST){
        $cate=new Categoria();
        $cate->setNombre($_POST['txtNom']);
        $cate->setIdFamilia($_POST['txtDes']);
        $log=new LCategoria();
        $log->guardar($cate);
        header('Location: cargarcategorias.php');
    }
?>
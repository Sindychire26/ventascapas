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
        <h1>Módulo de Categorias</h1>
        <hr>
        <a href="guardarcategoria.php">Crear Nuevo</a>
        <?php
            require_once '../entidades/Categoria.php';
            require_once '../interfaces/ICategoria.php';
            require_once '../logica/LCategoria.php';
            $log=new LCategoria();
            $categorias= $log->cargar();
        ?>
        <table border='1'>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>idfamilia</th>
                    <th>Modificar</th>
                    <th>Borrar</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach($categorias as $cate){
                ?> 
                <tr>
                    <td><?=$cate->getIdCategoria()?></td>
                    <td><?=$cate->getNombre()?></td>
                    <td><?=$cate->getIdFamilia()?></td>

                    <td><a href="modificarcategoria.php">Modificar</a></td>
                    <td><a href="borrarcategoria.php?idcate=<?= $cate->getIdCategoria() ?>">Borrar</a></td>
                </tr>
                <?php
                    }       
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
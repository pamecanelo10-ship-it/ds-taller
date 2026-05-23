<?php 
    require_once 'modelo/auto.php';

    $p = new Auto();    
    $listaAutos = $p->BuscarTodas();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de autos</title>
</head>
<body>
    <h1>Listado de autos</h1>
    <a href="agregar.php">Agregar nueva auto</a>
    <br>
    <?php foreach ($listaAutos as $p){ 
         echo 'Marca:' . $p->Marca . ' | Modelo: '.  $p->Modelo . ' | Version: ' . $p->Version; ?>
         <a href="editar.php?id=<?php echo $p->Id; ?>">Editar</a> <hr>
     <?php    
     } ?>

</body>
</html>
<?php

require_once __DIR__ . '/modelo/auto.php';

$Id = $_GET['id'];

if ($_POST) {
    $Persona = new auto();
    $Persona->Id = $Id;
    $Persona->Marca = $_POST['Marca'];
    $Persona->Modelo = $_POST['Modelo'];
    $Persona->Version = $_POST['Version'];
    $Persona->Modificar();

    header('Location: index.php');
    exit;
}

$p=new Auto();
$AutoActual = $p->BuscarPorId($Id);

?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Editar Auto</title>
</head>
<body>
<h1>Editar Auto</h1>

<form method="post">
    <input type="hidden" name="Id" value="<?php echo $AutoActual->Id; ?>">
    <label>Nombre
        <input type="text" name="Nombre" value="<?= $AutoActual->Marca ?>">
    </label>
    <label>Apellido
        <input type="text" name="Apellido" value="<?= $AutoActual->Modelo ?>">
    </label>
    <label>DNI
        <input type="text" name="Dni" value="<?= $AutoActual->Version ?>">
    </label>
    <button type="submit">Actualizar</button>
</form>

<p><a href="index.php">Volver al listado</a></p>
</body>
</html>

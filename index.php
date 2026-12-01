<?php
    require_once 'src/Tarea.php';
    require_once 'src/TareaUrgente.php';
    require_once 'src/Almacen.php';
    require_once 'src/AlmacenJson.php';

    $almacen = new AlmacenJson('tareas.json');
    $tareas = $almacen->cargar();
    $mensaje = '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Tareas</title>
</head>
<body>
    <h1>Lista de Tareas</h1>

    <ul>
        <?php foreach ($tareas as $tarea):?>
            <li>
                <?= $tarea->getId() ?> - <?= htmlspecialchars($tarea->getEtiqueta()) ?> ( <?= $tarea->estaHecha() ? 'Hecha' : 'Pendiente' ?> )
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
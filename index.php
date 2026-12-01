<?php
    require_once 'src/Tarea.php';
    require_once 'src/TareaUrgente.php';
    require_once 'src/Almacen.php';
    require_once 'src/AlmacenJson.php';

    $almacen = new AlmacenJson('tareas.json');
    $tareas = $almacen->cargar();
    $mensaje = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $accion = $_POST['accion'] ?? '';
        // $mensaje = $accion;
        if ($accion === 'nueva') {
            $texto = trim($_POST['texto'] ?? '');
            // $mensaje = "Entra en el Nueva";
            if ($texto === '') {
                $mensaje = "Escribe el texto de la tarea";
            } else {
                $nuevoId = 1;
                foreach ($tareas as $tarea) {
                    if($tarea->getId() >= $nuevoId){
                        $nuevoId = $tarea->getId() + 1;
                    }
                }
                if (isset($_POST['urgente'])) {
                    $tareas [] = new TareaUrgente($nuevoId, $texto);
                } else {
                    $tareas [] = new Tarea($nuevoId, $texto);
                }
                $almacen->guardar($tareas);
                $mensaje = "Tarea añadida";
            }
        }
    }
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

    <?php if ($mensaje !== ''): ?>
        <p><?= htmlspecialchars($mensaje) ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="accion" value="nueva">
        <input type="text" name="texto" placeholder="Nueva tarea">
        <label><input type="checkbox" name="urgente">Urgente</label>
        <button type="submit">Añadir</button>
    </form>
    <ul>
        <?php foreach ($tareas as $tarea):?>
            <li>
                <?= $tarea->getId() ?> - <?= htmlspecialchars($tarea->getEtiqueta()) ?> ( <?= $tarea->estaHecha() ? 'Hecha' : 'Pendiente' ?> )
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
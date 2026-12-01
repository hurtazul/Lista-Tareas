<?php
    
    require_once 'src/Tarea.php';
    require_once 'src/TareaUrgente.php';
    require_once 'src/Almacen.php';
    require_once 'src/AlmacenJson.php';

    $tareas = [
        new Tarea(1,"Comprar Pan"),
        new TareaUrgente(2, 'Pagar la luz'),
    ];

    $tareas[0]->marcarHecha();

    $almacen = new AlmacenJson('tareas.json');
    $almacen->guardar($tareas);

    foreach ($almacen->cargar() as $tarea) {
        $estado = $tarea->estaHecha() ? 'hecha' : 'pendiente';
        echo $tarea->getId() . ' - ' . $tarea->getEtiqueta() . " - ($estado)\n";
    }

?>
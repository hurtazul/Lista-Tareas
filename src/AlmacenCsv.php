<?php

    class AlmacenCsv implements Almacen {

        private string $archivo;

        public function __construct(string $archivo) {
            $this->archivo = $archivo;
        }

        public function cargar(): array {
            if (!file_exists($this->archivo)) {
                return [];
            }
            $tareas = [];
            $f = fopen($this->archivo, 'r');
            // Cada linea del CSV: id, texto, hecha (1 o 0), tipo, fechaLimite
            while (($fila = fgetcsv($f, null, ',','"','')) !== false) {
                $id = (int) $fila[0];
                $texto = $fila[1];
                $hecha = $fila[2] === '1';
                $tipo = $fila[3];

                if ($tipo === 'urgente') {
                    $tareas[] = new TareaUrgente($id, $texto, $hecha);
                } elseif ($tipo === 'fecha') {
                    $tareas[] = new TareaConFecha($id, $texto, $fila[4], $hecha);
                } else {
                    $tareas[] = new Tarea($id, $texto, $hecha);
                }
            }
            fclose($f);
            return $tareas;
        }

        public function guardar(array $tareas): void {
            $f = fopen($this->archivo, 'w');
            foreach ($tareas as $tarea) {
                $datos = $tarea->toArray();
                fputcsv($f, [
                    $datos['id'],
                    $datos['texto'],
                    $datos['hecha'] ? '1' : '0',
                    $datos['tipo'],
                    $datos['fechaLimite'] ?? '',
                ], ',', '"', '');
            }
            fclose($f);
        }
    }
?>
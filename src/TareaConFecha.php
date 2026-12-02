<?php

    class TareaConFecha extends Tarea {

        protected string $fechaLimite;

        public function __construct(int $id, string $texto, string $fechaLimite, bool $hecha = false){
            parent::__construct($id,$texto,$hecha);
            $this->fechaLimite = $fechaLimite;
        }

        public function getFechaLimite():string {
            return $this->fechaLimite;
        }

        #[Override]
        public function getEtiqueta(): string {
            return $this->texto . ' (hasta ' . $this->fechaLimite . ")";
        }

        #[Override]
        public function getTipo(): string {
            return 'fecha';
        }

        #[Override]
        public function toArray(): array{
            $datos = parent::toArray();
            $datos['fechaLimite'] = $this->fechaLimite;
            return $datos;
        }
    }
?>
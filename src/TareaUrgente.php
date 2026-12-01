<?php
    class TareaUrgente extends Tarea {

        public function getEtiqueta(): string {
            return '[URGENTE]' . $this->texto;
        }

        #[Override]
        public function getTipo(): string
        {
            return 'urgente';
        }
    }
?>
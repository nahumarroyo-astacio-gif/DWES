<?php

    class cubo{
        private $capacidad;
        private $contenido;

        public function __construct ($capacidad, $contenido = 0){
          
            $this->capacidad = $capacidad;
            $this->contenido = $contenido;
        }

        public function getCapacidad (){
          
            return $this->capacidad;
        }

        public function getContenido (){

            return $this->contenido;
        }   

        public function verter ($destino){
          
            $espacioLibre = $destino->getCapacidad() - $destino->getContenido();

            if ($this->contenido <= $espacioLibre) {
                $cantidad = $this->contenido;
            } else{
                $cantidad = $espacioLibre;
            }

            $this->contenido -= $cantidad;
            $destino->contenido += $cantidad;
        }

    }

?>
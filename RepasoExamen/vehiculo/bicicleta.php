<?php

    class bicicleta extends vehiculo{

        private $tipo;

        public function __construct ($tipo){
            parent::__construct();
            $this->tipo = $tipo;
        }

        public function getTipo (){
          return $this->tipo;
        }

    }

?>
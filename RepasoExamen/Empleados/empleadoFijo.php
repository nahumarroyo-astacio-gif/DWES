<?php

    class empleadoFijo extends empleado{

        private $departamento;

        public function __construct ($departamento, $nombre, $apellido, $sueldo){
            $this->departamento = $departamento;
            parent::__construct($nombre, $apellido, $sueldo);
        }

        public function getDepartamento (){
          return $this->departamento;
        }

    }

?>
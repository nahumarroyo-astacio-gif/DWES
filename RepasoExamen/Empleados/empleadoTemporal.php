<?php

    class empleadoTemporal extends empleado{

        private $fechaFinContrato;

        public function __construct ($fechaFinContrato, $nombre, $apellido, $sueldo){
            $this->fechaFinContrato = $fechaFinContrato;
            parent::__construct($nombre, $apellido, $sueldo);
        }

        public function getFechaFinContrato (){
          return $this->fechaFinContrato;
        }

    }

?>
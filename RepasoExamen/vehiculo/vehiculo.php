<?php

    class vehiculo{

        private $kilometros;
        private static $vehiculosCreados = 0;
        private static $kmTotales = 0;

        public function __construct (){
            $this->kilometros = 0;
            self::$vehiculosCreados++;
        }

        public function getKmRecorridos (){
            return $this->kilometros;
        }

        public function recorre ($km){
            $this->kilometros += $km;
            self::$kmTotales += $km;
        }

        public static function getVehiculosCreados (){
            return self::$vehiculosCreados;
        }

        public static function getKmTotales(){
            return self::$kmTotales;
        }

    }

?>
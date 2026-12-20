<?php

    class gasto{
        private $concepto;
        private $cantidad;
        private $categoria;
        private $fecha;
        private static $numeroGastos = 0;

        public function __construct ($concepto, $cantidad, $categoria){
          $this->concepto = $concepto;
          $this->cantidad = $cantidad;
          $this->categoria = $categoria;
          $this->fecha = time();
          self::$numeroGastos++;
        }

        public function getConcepto (){
          return $this->concepto;
        }

        public function getCantidad (){
          return $this->cantidad;
        }

        public function getCategoria (){
          return $this->categoria;
        }

        public function getFecha (){
          return date("d/m/Y H:i:s", $this->fecha);
        }

        public static function getNumeroGastos (){
          return self::$numeroGastos;
        }

        //Restauramos el contador de gastos
        public static function restaurar($numero){
            self::$numeroGastos = $numero;
        }

    }

?>
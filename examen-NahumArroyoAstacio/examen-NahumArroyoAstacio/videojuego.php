<?php

    class videojuego{
        private $titulo;
        private $plataforma;
        private $fechaAlta;
        private $completado;
        private static $totalJuegos = 0;
        private static $totalCompletados = 0;

        public function __construct ($titulo, $plataforma){
          $this->titulo = $titulo;
          $this->plataforma = $plataforma;
          $this->fechaAlta = time();
          $this->completado = false;
          self::$totalJuegos++;
          self::$totalCompletados++;
        }

        public function getTitulo (){
          return $this->titulo;
        }

        public function getPlataforma (){
          return $this->plataforma;
        }

        public function getFechaAlta (){
          return date("d/m/Y H:i:s", $this->fechaAlta);
        }

        public function getCompletado (){
          return $this->completado;
        }

        public static function getTotalJuegos (){
          return self::$totalJuegos;
        }

        public static function getTotalCompletados (){
          return self::$totalCompletados;
        }

        public static function marcarCompletado (){
          $this->completado = true;
          self::$totalCompletados;
        }

        public static function restaurar ($totalJuegos, $totalCompletados){
          self::$totalCompletados = $totalCompletados;
          self::$totalJuegos = $totalJuegos;
        }

    }

?>
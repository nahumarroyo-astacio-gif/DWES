<?php

    class tarea{
        private $id;
        private $titulo;
        private $descripcion;
        private $prioridad;
        private $fechaCreacion;
        private $completada;
        private static $contador = 0;
        private static $ultimaTarea;

        public function __construct ($titulo, $descripcion, $prioridad){
          self::$contador++;
          $this->id = self::$contador;
          $this->titulo = $titulo;
          $this->descripcion = $descripcion;
          $this->prioridad = $prioridad;
          $this->fechaCreacion = time();
          $this->completada = false;

          self::$ultimaTarea = $titulo;
        }

        public function getId (){
          return $this->id;
        }

        public function getTitulo (){
          return $this->titulo;
        }

        public function getDescripcion (){
          return $this->descripcion;
        }
        
        public function getPrioridad (){
          return $this->prioridad;
        }

        public function getFechaCreacion (){
          return $this->fechaCreacion;
        }

        public function getCompletada (){
          return $this->completada;
        }

        public static function getContador (){
          return self::$contador;
        }

        public static function getUltimaTarea (){
          return self::$ultimaTarea;
        }

        public function completar (){
          $this->completada = true;
        }

        public static function restaurar($contador, $ultimaTarea){
          self::$contador = $contador;
          self::$ultimaTarea = $ultimaTarea;
        }

    }

?>
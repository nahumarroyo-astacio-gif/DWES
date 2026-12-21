<?php

class nota{

    private $titulo;
    private $texto;
    private $creacion;

    public static $ultima;
    public static $fecha;

    public function __construct ($titulo, $texto){
      
        $this->titulo = $titulo;
        $this->texto = $texto;

        $this->creacion = time();

        self::$ultima = $titulo;
        self::$fecha = $this->creacion;
    }

    public function getTitulo (){
      return $this->titulo;
    }

    public function getTexto (){
      return $this->texto;
    }

    public function getCreacion (){
      return $this->creacion;
    }

}

?>
<?php
  
  class menu{
    private $nombre;
    private $titulo = [];
    private $enlace = [];

    public function __construct ($nombre){
      $this->nombre = $nombre;
    }

    public function getNombre (){
      return $this->nombre;
    }

    public function agregarElemento ($titulo, $enlace){
        $this->titulo[] = $titulo;
        $this->enlace[] = $enlace;
    }

    public function mostrarHorizontal (){
      
        for ($i=0; $i < count($this->titulo); $i++) { 
            echo "<a href= '". $this->enlace[$i] ."'>" . $this->titulo[$i] . "</a>";
        }

    }

    public function mostrarVertical (){
      
        for ($i=0; $i < count($this->titulo); $i++) { 
            echo "<a href='" . $this->enlace[$i] . "'>" . $this->titulo[$i] . "</a><br>";
        }

    }

  }

?>
<?php

class zona{

    private $nombre;
    private $entradasDisponibles;
    private $precio;
    private $ingresos;

    public function __construct ($nombre, $entradasDisponibles, $precio){
      $this->nombre = $nombre;
      $this->entradasDisponibles = $entradasDisponibles;
      $this->precio = $precio;
      $this->ingresos = 0;
    }

    public function vender ($cantidad){
      if ($cantidad <= 0) {
        return false;
      }

      if ($cantidad > $this->entradasDisponibles) {
        return false;
      }

      $this->entradasDisponibles -= $cantidad;
      $this->ingresos += $cantidad * $this->precio;

      return true;
    }

    public function getNombre (){
      return $this->nombre;
    }

    public function getEntradasDisponibles (){
      return $this->entradasDisponibles;
    }

    public function getPrecio (){
      return $this->precio;
    }

    public function getIngresos (){
      return $this->ingresos;
    }
}

?>
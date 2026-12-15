<?php

include_once("vehiculo.php");

class coche extends vehiculo{

    private $marca;
    private $modelo;

    public function __construct ($marca, $modelo){
      parent::__construct();
      $this->marca = $marca;
      $this->modelo = $modelo;
    }

    public function getMarca (){
      return $this->marca;
    }

    public function getModelo (){
      return $this->modelo;
    }

    public function quemarRueda (){
      return "El coche está quemando rueda";
    }

}

?>
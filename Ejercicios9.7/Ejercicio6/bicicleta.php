<?php

include_once("vehiculo.php");

class bicicleta extends vehiculo{

    private $tipo;

    public function __construct ($tipo){
      parent::__construct();    //Llama al constructor de la clase padre. Así contamos también las bicicletas comovehículos creados
      $this->tipo = $tipo;
    }

    public function getTipo (){
      return $this->tipo;
    }

    public function hacerCaballitos (){
      return "La bicicleta está haciendo el caballito";
    }
}

?>
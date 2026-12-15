<?php

class dadoPoker{
    private $figuras = ["As", "K", "Q", "J", "7", "8"];
    private $figuraActual;

    private static $tiradasTotales = 0;

    public function __construct (){
      $this->figuraActual = "Sin tirar";
    }

    public function tira (){
      $numero = rand(0,5);
      $this->figuraActual = $this->figuras[$numero];

      self::$tiradasTotales++;
    }

    public function nombreFigura (){
      return $this->figuraActual;
    }

    public static function getTiradasTotales (){
      return self::$tiradasTotales;
    }
}

?>
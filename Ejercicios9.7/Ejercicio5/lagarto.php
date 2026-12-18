<?php

include_once("animal.php");

class lagarto extends animal{

    public function tomarSol (){
        echo $this->nombre . " está tomando el sol <br>";
    }

    public function cambiarPiel (){
      echo $this->nombre . " está cambiando la piel <br>";
    }

    public function reptar (){
      echo $this->nombre . "está reptando <br>";
    }

    public function hacerSonido (){
      echo $this->nombre . " emite un pequeño sonido <br>";
    }
}

?>
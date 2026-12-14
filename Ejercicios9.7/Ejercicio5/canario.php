<?php

include_once("ave.php");

class canario extends ave{

    public function cantar (){
      echo $this->nombre . " esta cantando: Pio pio <br>";
    }

    public function saltar (){
      echo $this->nombre . " está saltando <br>";
    }

    public function buscarSemillas (){
      echo $this->nombre . " está buscando semillas <br>";
    }

}

?>
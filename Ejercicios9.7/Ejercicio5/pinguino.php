<?php

include_once("ave.php");

class pinguino extends ave{
    public function nadar (){
      echo $this->nombre . " está nadando <br>";
    }

    public function deslizarse (){
      echo $this-> nombre . " se desliza por el hielo <br>";
    }

    public function pescar (){
      echo $this->nombre . " está pescando <br>";
    }

    public function volar (){
        echo $this->nombre . " no puede volar";
    }

    public function hacerSonido (){
      echo $this->nombre . " hace sonido de pingüino <br>";
    }
}

?>
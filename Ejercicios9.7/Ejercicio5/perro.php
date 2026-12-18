<?php

    include_once("mamifero.php");

    class perro extends mamifero{
    
    public function ladrar (){
        echo $this->nombre . " dice: Guau <br>";  
    }
    
    public function jugar (){
      echo $this->nombre . " está jugando <br>";
    }

    public function olfatear (){
      echo $this->nombre . " esta olfatenado <br>";
    }

    }



?>
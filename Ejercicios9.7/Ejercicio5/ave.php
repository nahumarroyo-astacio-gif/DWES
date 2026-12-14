<?php

    include_once("animal.php");

    class ave extends animal{

        public function volar (){
          
        echo $this->nombre . "está volando <br>";
        }

        public function ponerHuevos (){
          
        echo $this->nombre . " ha puesto un huevo <br>";
        }

        public function extenderAlas (){
          
        echo $this->nombre . " está extendiendo sus alas <br>";
        }
    }

?>
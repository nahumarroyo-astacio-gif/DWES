<?php

    include_once("animal.php");

    class mamifero extends animal{
        public function amamantar (){
          
        echo $this->nombre . " está amamantando <br>";
        }

        public function caminar (){
          
        echo $this->nombre . " está caminando <br>";
        }

        public function tenerPelo (){
          
        echo $this->nombre . " tiene pelo <br>";
        }
    }
?>
<?php

    class animal{

        private $nombre;
        private $edad;

        public function __construct ($nombre, $edad){
          
        $this->nombre = $nombre;
        $this->edad = $edad;
        }

        public function comer (){
          
        echo $this->nombre . " está comiendo <br>";
        }

        public function dormir (){
          
        echo $this->nombre . " está durmiendo <br>";
        }

        public function hacerSonido (){
          
        echo $this->nombre . " hace un sonido <br>";
        }
    }

?>
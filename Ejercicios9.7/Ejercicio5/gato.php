<?php
    
    include_once("mamifero.php");

    class gato extends mamifero{

        public function maullar (){
            echo $this->nombre . " dice: Miau <br>";
        }

        public function arañar (){
            echo $this->nombre . " esta arañando <br>";
        }

        public function ronronear (){
            echo $this->nombre . " esta ronroneando <br>";
        }
    }

?>
<?php
class empleado{

    private $nombre;
    private $sueldo;

    public function __construct ($nombre, $sueldo){
      
    $this->nombre = $nombre;
    $this->sueldo = $sueldo;

    }

    public function asigna($nombre, $sueldo){
      
        if ($nombre == $this->nombre) {
            $this->sueldo = $sueldo;
        }

    }

    public function impuestos (){
      
        echo "Empleado: " . $this->nombre;

        if ($this->sueldo > 3000) {
            echo "Debe pagar impuestos";
        } else {
            echo "No debe pagar impuestos";
        }

    }

    public function getNombre (){
      return $this->nombre;
    }

    public function getSueldo (){
      return $this->sueldo;
    }

    public function setSueldo ($sueldo){
      $this->sueldo = $sueldo;
    }


}

?>
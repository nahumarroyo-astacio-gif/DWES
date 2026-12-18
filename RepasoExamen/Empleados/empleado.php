<?php

    class empleado{

    private $nombre;
    private $apellido;
    private $sueldo;
    private static $empleadosCreados = 0;

    public function __construct ($nombre, $apellido, $sueldo){  
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->sueldo = $sueldo;
        self::$empleadosCreados++;
    }

    public function getNombre (){
      return $this->nombre;
    }

    public function getApellido (){
      return $this->apellido;
    }

    public function getSueldo (){
      return $this->sueldo;
    }

    public function subirSueldo ($cantidad){
      $this->sueldo += $cantidad;
    }

    public static function getEmpleadosCreados (){
      return self::$empleadosCreados;
    }

    }

?>
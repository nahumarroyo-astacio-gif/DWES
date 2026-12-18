<?php

    class factura{
        private static $IVA = 21;

        private $importeBase;
        private $fecha;
        private $estado;
        private $productos = [];

        public function __construct ($fecha, $estado = "pendiente"){
          
            $this->fecha = $fecha;
            $this->estado = $estado;
            $this->importeBase = 0;

        }

        public function getFecha (){
          return $this->fecha;
        }

        public function getEstado (){
            return $this->estado;
        }

        public function getImporteBase (){
          return $this->importeBase;
        }

        public function setFecha ($fecha){
          $this->fecha = $fecha;
        }

        public function setEstado ($estado){
          if ($estado == "pagada" || $estado == "pendiente") {
            $this->estado = $estado;
          }
        }

        public function AñadeProducto ($nombre, $precio, $cantidad){
          
        $producto = [
            "nombre" => $nombre,
            "precio" => $precio,
            "cantidad" => $cantidad
        ];

        $this->productos[] = $producto;
        $this->importeBase += $precio * $cantidad;
        }

        public function ImprimeFactura (){
          echo "<h2>FACTURA</h2>";

          echo "Fecha: " . $this->fecha . "<br>";
          echo "Estado: " . $this->estado . "<br><br>";

          echo "<h3>Productos</h3>";

          foreach ($this->productos as $producto) {
            
          echo "Nombre: " . $producto["nombre"] . "<br>";
          echo "Precio: " . $producto["precio"] . " €<br>";
          echo "Cantidad: " . $producto["cantidad"] . "<br>";
          echo "Subtotal: " . ($producto["precio"] * $producto["cantidad"]) . " €<br>";
          }

          $iva = $this->importeBase * self::$IVA /100; //sirve para acceder a un atibuto estatico dentro de la misma clase
          $total = $this->importeBase + $iva;

          echo "Importe base: " . $this->importeBase . " €<br>";
          echo "IVA (" . self::$IVA . "%): " . $iva . " €<br>";
          echo "<strong>Total: " . $total . " €</strong>";
        }
    }

?>
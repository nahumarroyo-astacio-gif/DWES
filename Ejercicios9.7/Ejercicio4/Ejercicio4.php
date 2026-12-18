<?php

    include_once("factura.php");

    $factura = new Factura("12/12/2026");

    $factura->AñadeProducto("Teclado", 25, 2);
    $factura->AñadeProducto("Ratón", 15, 1);
    $factura->AñadeProducto("Monitor", 150, 1);

    $factura->ImprimeFactura();

?>
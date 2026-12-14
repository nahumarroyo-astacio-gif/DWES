<?php

include_once("Gato.php");
include_once("Perro.php");
include_once("Canario.php");
include_once("Pinguino.php");
include_once("Lagarto.php");

$gato = new Gato("Michi", 3);
$perro = new Perro("Rocky", 5);
$canario = new Canario("Piolin", 2);
$pinguino = new Pinguino("Pingu", 4);
$lagarto = new Lagarto("Rango", 2);

echo "<h2>GATO</h2>";
$gato->comer();
$gato->dormir();
$gato->maullar();
$gato->arañar();
$gato->ronronear();
$gato->hacerSonido();

echo "<h2>PERRO</h2>";
$perro->comer();
$perro->caminar();
$perro->ladrar();
$perro->jugar();
$perro->olfatear();

echo "<h2>CANARIO</h2>";
$canario->comer();
$canario->volar();
$canario->cantar();
$canario->saltar();
$canario->buscarSemillas();

echo "<h2>PINGÜINO</h2>";
$pinguino->comer();
$pinguino->nadar();
$pinguino->deslizarse();
$pinguino->pescar();
$pinguino->volar();

echo "<h2>LAGARTO</h2>";
$lagarto->comer();
$lagarto->tomarSol();
$lagarto->cambiarPiel();
$lagarto->reptar();

?>
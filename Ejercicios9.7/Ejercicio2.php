<?php
 include_once("menu.php");
 session_start();

 if (!isset($_SESSION["menus"])) {
    $_SESSION["menus"] = [];
 }

 if (isset($_POST["crear"])) {
    $nombre = $_POST["nombre"];

    $menu = new Menu($nombre);

    $_SESSION["menus"][$nombre] = $menu;
 }

 if (isset($_POST["agregar"])) {
    $nombre = $_POST["menu"];
    $titulo = $_POST["titulo"];
    $enlace = $_POST["enlace"];

    $_SESSION["menus"][$nombre]->agregarElemento($titulo, $enlace);
 }

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Ejercicio 1</title>
</head>
<body>

   <h2>Crear menú</h2>

   <form method ="POST">

      Nombre del menu:
      <input type="text" name="nombre" required>
      <input type="submit" name="crear" value="Crear menú">
   </form>

   <h2>Seleccionar menú</h2>

   <form method="POST">
      <select name="menu">
         <?php
            foreach($_SESSION["menus"] as $nombre => $menu){
               echo "<option value='" . $nombre . "'>" . $nombre . "</option>";
            }
         ?>
      </select>

      <input type="submit" name="seleccionar" value="Seleccionar">

   </form>

   <?php

   if(isset($_POST["seleccionar"]) || isset($_POST["agregar"])){
      $nombre = $_POST["menu"];
   
   ?>

   <h2>Añadir elementos al menu</h2>

   <form method="POST">

      <input type="hidden" name="menu" value="<?php echo $nombre; ?>">

      Titulo:
      <input type="text" name="titulo" required>

      Enlace:
      <input type="text" name="enlace" required>

      <input type="submit" name="agregar" value="Añadir">

   </form>

   <h2>Menú vertical</h2>

   <?php

      $_SESSION["menus"][$nombre]->mostrarVertical();
}

   ?>
</body>
</html>
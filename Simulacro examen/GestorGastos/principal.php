<?php
  include_once("gasto.php");
  session_start();

  //Comprobamos si el usuario ha iniciado sesion
  if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit();
  }

  //Recogemos el usuario de la sesion
  $usuario = $_SESSION["usuario"];

  //Creamos el array de gastos del usuario si no existe
  if (!isset($_SESSION["gastos"][$usuario])) {
    $_SESSION["gastos"][$usuario] = [];
  }

  //Comprobamos si existe el contador
  if (!isset($_SESSION["numeroGastos"])) {
    $_SESSION["numeroGastos"] = 0;
  }

  //Recuperamos metodo estatico
  gasto::restaurar($_SESSION["numeroGastos"]);

  $error = "";

  //Comprobamos si se ha pulsado añadir gasto
  if (isset($_POST["anadir"])) {
    //Recogemos los datos del formulario
    $concepto = trim($_POST["concepto"]);
    $cantidad = trim($_POST["cantidad"]);
    $categoria = $_POST["categoria"];

    //Validamos los datos
    if ($concepto == "" || $cantidad <= 0 || !in_array($categoria, ["alimentacion", "transporte", "ocio"])) {
        $error = "Los datos introducidos no son validos";
    } else {
        //Creamos el objeto
        $gasto = new Gasto($concepto, $cantidad, $categoria);

        //Guardamos el gasto en la sesión
        $_SESSION["gastos"][$usuario][] = serialize($gasto);

        //Guardamos los atributos estáticos
        $_SESSION["numeroGastos"] = gasto::getNumeroGastos();
        header("Location: principal.php");
        exit();
    }
  }

  $total = 0;

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Principal</title>
</head>

<body>

    <h1>Gestor de gastos</h1>
    <h2>¡Bienvenido, <?php echo htmlspecialchars($usuario); ?>!</h2>
    <hr>
    <h2>Añadir un gasto</h2>
    <form action="principal.php" method="POST">

        <label>Concepto:</label>
        <input type="text" name="concepto" required>
        <br><br>
        <label>Cantidad:</label>
        <input type="number" name="cantidad" min="0.01" step="0.01" required>
        <br><br>
        <label>Categoría:</label>
        <select name="categoria">
            <option value="alimentacion">Alimentación</option>
            <option value="transporte">Transporte</option>
            <option value="ocio">Ocio</option>
        </select>
        <br><br>
        <input type="submit" name="anadir" value="Añadir gasto">
    </form>
    <?php
        if($error != ""){
            echo $error;
        }    
    ?>
    <hr>
    <h2>Mis gastos</h2>

    <table border="1">
        <tr>
            <th><strong>Concepto</strong></th>
            <th><strong>Cantidad</strong></th>
            <th><strong>Categoría</strong></th>
            <th><strong>Fecha</strong></th>
        </tr>
        <?php
        
            foreach ($_SESSION["gastos"][$usuario] as $gastoSerializado) {
                //Recuperamos el objeto
                $gasto = unserialize($gastoSerializado);
        ?>

        <tr>
            <td><?php echo htmlspecialchars($gasto->getConcepto()); ?></td>
            <td><?php echo $gasto->getCantidad(); ?>€</td>
            <td><?php echo htmlspecialchars($gasto->getCategoria()); ?></td>
            <td><?php echo $gasto->getFecha(); ?></td>
        </tr>

        <?php
        //Sumamos la cantidad al total
            $total = $total + $gasto->getCantidad();
        }
        ?>

        
    </table>

    <h3>Total gastado: <?php echo number_format($total, 2, ",", "."); ?>€</h3>
    <h3>Número de gastos: <?php echo gasto::getNumeroGastos(); ?></h3>
    <hr>
    <form action="cerrarSesion.php" method="POST">
        <input type="submit" name="cerrar" value="Cerrar sesión">
    </form>

</body>

</html>
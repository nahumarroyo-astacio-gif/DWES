<?php
  
    include_once("nota.php");
    session_start();

    //Comprobamos si el usuario ha iniciado sesión
    if(!isset($_SESSION["usuario"])){
        header("Location: index.php");
        exit();
    }

    //Recogemos el usuario de la sesión
    $usuario = $_SESSION["usuario"];

    // Recuperamos los datos de la última nota creada
    if(isset($_SESSION["ultima"])){
        nota::$ultima = $_SESSION["ultima"];
        nota::$fecha = $_SESSION["fecha"];
    }

    //Comprobamos si el usuario tiene un array de notas
    if(!isset($_SESSION["notas"][$usuario])){
        $_SESSION["notas"][$usuario] = array();
    }

    if(isset($_POST["anadir"])){
        //recogemos el titulo
        $titulo = $_POST["titulo"];
        //recogemos el texto
        $texto = $_POST["texto"];

        //Creamos un objeto de la clase Nota
        $nota = new Nota($titulo, $texto);

        //Guardamos la nota en el array del usuario
        $_SESSION["notas"][$usuario][] = $nota;

        //Guardamos los datos de la última nota creada
        $_SESSION["ultima"] = $titulo;
        $_SESSION["fecha"] = $nota->getCreacion();
    }

    //Comprobamos si se ha seleccionado una nota y si existe
    if(isset($_GET["nota"]) && isset($_SESSION["notas"][$usuario][$_GET["nota"]])){

        //Recogemos el indice de la nota
        $indice = $_GET["nota"];

        //Obtenemos la nota seleccionada
        $notaSeleccionada = $_SESSION["notas"][$usuario][$indice];

    }else{
        $notaSeleccionada = null;
    }

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Principal</title>
</head>

<body>

    <h1>Panel de notas del usuario
        <?php echo htmlspecialchars($usuario); ?>
    </h1>

    <p>
        <strong>Última nota creada:</strong>
        <?php
            if(nota::$ultima != null){
                echo htmlspecialchars(nota::$ultima);
            }else{
                echo "Ninguna nota registrada";
            } 
        ?>
        <br>
        <strong>Fecha:</strong>
        <?php
            if(nota::$fecha != null){
                echo date("d/m/Y - H:i:s", nota::$fecha);
            }else{
                echo "01/01/1970 - 01:00:00";
            }
        ?>
    </p>

    <table border="1">
        <tr>
            <td>
                <table border="1">
                    <tr>
                        <th>Título</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                    </tr>

                    <?php
                foreach($_SESSION["notas"][$usuario] as $indice => $nota){

                    $fecha = $nota->getCreacion();

                    echo "<tr>";
                    echo "<td><a href='principal.php?nota=$indice'>" . htmlspecialchars($nota->getTitulo()) . "</a></td>";
                    echo "<td>" . date("d/m/Y", $fecha) . "</td>";
                    echo "<td>" . date("H:i:s", $fecha) . "</td>";
                    echo "</tr>";
                }
                ?>
                </table>
            </td>

            <td>
                <?php
            if($notaSeleccionada != null){
                echo "<h3>" . htmlspecialchars($notaSeleccionada->getTitulo()) . "</h3>";
                echo nl2br(htmlspecialchars($notaSeleccionada->getTexto()));
            }else{
                echo "Selecciona una nota para ver su contenido";
            }
            ?>
            </td>
        </tr>
    </table>

    <h3>Añadir nota nueva</h3>

    <form action="principal.php" method="POST">

        <label>TÍTULO</label>
        <input type="text" name="titulo" required>

        <br>

        <label>TEXTO:</label>
        <textarea name="texto" rows="5" cols="40" required></textarea>

        <br><br>

        <input type="submit" name="anadir" value="AÑADIR">

    </form>

    <form action="cerrarSesion.php" method="POST">
        <input type="submit" name="cerrar" value="CERRAR SESION">
    </form>

</body>

</html>
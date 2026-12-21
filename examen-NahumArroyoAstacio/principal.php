<?php

    include_once("videojuego.php");
    session_start();
    //Comprobamos si el usuario ha iniciado sesion
    if (!isset($_SESSION["usuario"])) {
        header("Location: index.php");
        exit();
    }
    //Recogemos el usuario de la sesion
    $usuario = $_SESSION["usuario"];

    //Creamos el array de videojuegos del usuario si no existe
    if (!isset($_SESSION["videojuego"][$usuario])) {
        $_SESSION["videojuego"][$usuario] = [];
    }

    //Inicializamos total juegos y juegos completados
    if (!isset($_SESSION["totalJ"])) {
        $_SESSION["totalJ"] = 0;
    }

    if (!isset($_SESSION["totalC"])) {
        $_SESSION["totalC"] = 0;
    }

    //Reduperamos los atributos estaticos
    videojuego::restaurar(
        $_SESSION["totalJ"],
        $_SESSION["totalC"]
    );

    $error = "";

    //Comprobamos si se ha pulsado añadir videojuego
    if (isset($_POST["anadir"])) {
        //Recogemos los datos del formulario
        $titulo = trim($_POST["titulo"]);
        $plataforma = $_POST["plataforma"];

        //Validamos los datos
        if ($titulo == "" || !in_array($plataforma, ["pc", "play", "xbox", "nintendo"])) {
            $error = "Los datos introducidos no son validos";
        }else{

            //Creamos el objeto
            $videojuego = new Videojuego($titulo, $plataforma);
            //Guardamos el videojuego en la sesión
            $_SESSION["videojuego"][$usuario][] = serialize($videojuego);

            //Guardamos los atributos estáticos
            $_SESSION["totalJ"] = videojuego::getTotalJuegos();
            $_SESSION["totalC"] = videojuego::getTotalCompletados();

            header("Location: principal.php");
            exit();
        }
    }

    //Comprobamos si se ha pulsado completar
    if(isset($_POST["completar"])){
        $indice = $_POST["indice"];

        if (isset($_SESSION["videojuego"][$usuario][$indice])) {

            $videojuego= unserialize($_SESSION["videojuego"]["usuario"][$indice]);
            $videojuego->completar();
            $_SESSION["videojuego"][$usuario][$indice] = serialize($videojuego);
            
        }

        header("Location: principal.php");
        exit();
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

    <h1>Colección de videojuegos</h1>
    <h2>¡Bienvenido, <?php echo htmlspecialchars($usuario) ?>!</h2>
    <hr>
    <h2>Añadir videojuego</h2>
    <form action="principl.php" method="POST">
        <label>Titulo:</label>
        <input type="text" name="titulo" required>
        <br><br>
        <label>Plataforma</label>
        <select name="plataforma">
            <option value="pc">PC</option>
            <option value="play">PlayStation</option>
            <option value="xbox">Xbox</option>
            <option value="nintendo">Nintendo</option>
        </select>
        <br><br>
        <input type="submit" nam="anadir" value="Añadir Videojuego">
    </form>

    <hr>
    <table border="1">
        <tr>
            <th><strong>Título</strong></th>
            <th><strong>Plataforma</strong></th>
            <th><strong>Fecha y hora</strong></th>
            <th><strong>Estado</strong></th>
        </tr>

        <?php
            foreach ($_SESSION["videojuego"][$usuario] as $indice => $objeto) {
                //Recuperamos el objeto
                $videojuego = unserialize($objeto);  
        ?>
        <tr>
            <td><?= $videojuego->getTitulo() ?></td>
            <td><?= $videojuego->getPlataforma() ?></td>
            <td><?= date("d/m/Y H:i:s", $videojuego->getFechaAlta())?></td>
            <td><?= $videojuego->getCompletado() ? "completada" : "Pendiente" ?></td>
            <td>

                    <form action="principal.php" method="POST">

                        <input type="hidden" name="indice" value="<?= $indice ?>">

                        <?php if (!$videojuego->getCompletado()) { ?>

                            <input type="submit" name="completar" value="Completar">

                        <?php } ?>

                        <input type="submit" name="eliminar" value="Eliminar">

                    </form>

                </td>
        </tr>

        <?php } ?>

    </table>
    
    <hr>

    <p><strong>Total juegos: <?php echo videojuego::getTotalJuegos(); ?></strong></p>
    <p><strong>Total completados:<?php echo videojuego::getTotalCompletados(); ?></strong></p>

    <hr>
    <form action="cerrarSesion.php" method="POST">
        <input type="submit" name="cerrar" value="Cerrar sesión">
    </form>

    
</body>
</html>
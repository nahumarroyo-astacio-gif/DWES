<?php

    include_once("tarea.php");
    session_start();

    // Comprobamos si el usuario ha iniciado sesión
    if (!isset($_SESSION["usuario"])) {
        header("Location: index.php");
        exit();
    }

    // Recogemos el usuario de la sesión
    $usuario = $_SESSION["usuario"];

    // Creamos el array de tareas del usuario si no existe
    if (!isset($_SESSION["tareas"][$usuario])) {
        $_SESSION["tareas"][$usuario] = [];
    }

    // Inicializamos el contador y la última tarea
    if (!isset($_SESSION["contador"])) {
        $_SESSION["contador"] = 0;
    }

    if (!isset($_SESSION["ultimaTarea"])) {
        $_SESSION["ultimaTarea"] = "Ninguna tarea registrada";
    }

    // Recuperamos los atributos estáticos
    Tarea::restaurar(
        $_SESSION["contador"],
        $_SESSION["ultimaTarea"]
    );

    $error = "";

    // Comprobamos si se ha pulsado crear tarea
    if (isset($_POST["crearTarea"])) {

        // Recogemos los datos del formulario
        $titulo = trim($_POST["titulo"]);
        $descripcion = trim($_POST["texto"]);
        $prioridad = $_POST["prioridad"];

        // Validamos los datos
        if ($titulo == "" || $descripcion == "" ||
            !in_array($prioridad, ["1", "2", "3"])) {

            $error = "Los datos introducidos no son válidos";

        } else {

            // Creamos el objeto
            $tarea = new Tarea($titulo, $descripcion, $prioridad);

            // Guardamos la tarea en la sesión
            $_SESSION["tareas"][$usuario][] = serialize($tarea);

            // Guardamos los atributos estáticos
            $_SESSION["contador"] = Tarea::getContador();
            $_SESSION["ultimaTarea"] = Tarea::getUltimaTarea();

            header("Location: principal.php");
            exit();
        }
    }

    // Comprobamos si se ha pulsado completar
    if (isset($_POST["completar"])) {

        $indice = $_POST["indice"];

        if (isset($_SESSION["tareas"][$usuario][$indice])) {

            $tarea = unserialize($_SESSION["tareas"][$usuario][$indice]);

            $tarea->completar();

            $_SESSION["tareas"][$usuario][$indice] = serialize($tarea);
        }

        header("Location: principal.php");
        exit();
    }

    // Comprobamos si se ha pulsado eliminar
    if (isset($_POST["eliminar"])) {

        $indice = $_POST["indice"];

        unset($_SESSION["tareas"][$usuario][$indice]);

        header("Location: principal.php");
        exit();
    }

    // Recogemos el filtro
    $filtro = $_GET["filtro"] ?? "todas";

    // Comprobamos si se ha seleccionado una tarea
    $seleccionada = null;

    if (isset($_GET["id"])) {

        $indice = $_GET["id"];

        if (isset($_SESSION["tareas"][$usuario][$indice])) {

            $seleccionada = unserialize(
                $_SESSION["tareas"][$usuario][$indice]
            );
        }
    }

    $total = count($_SESSION["tareas"][$usuario]);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Principal</title>
</head>
<body>

    <h1>Gestor de tareas</h1>

    <p>
        <strong>
            Usuario: <?= htmlspecialchars($usuario) ?> |
            Total de tareas: <?= $total ?> |
            Última tarea: <?= htmlspecialchars($_SESSION["ultimaTarea"]) ?>
        </strong>
    </p>

    <hr>

    <h2>Crear nueva tarea</h2>

    <?php
        if ($error != "") {
            echo "<p>$error</p>";
        }
    ?>

    <form action="principal.php" method="POST">

        <label>Título:</label>
        <input type="text" name="titulo" required>

        <br><br>

        <label>Descripción:</label>
        <textarea name="texto" rows="5" cols="40" required></textarea>

        <br><br>

        <label>Prioridad:</label>
        <select name="prioridad">
            <option value="1">1 Baja</option>
            <option value="2">2 Media</option>
            <option value="3">3 Alta</option>
        </select>

        <br><br>

        <input type="submit" name="crearTarea" value="Crear tarea">

    </form>

    <hr>

    <h2>Mis tareas</h2>

    <a href="principal.php?filtro=todas">Todas</a> |
    <a href="principal.php?filtro=pendientes">Pendientes</a> |
    <a href="principal.php?filtro=completadas">Completadas</a>

    <br><br>

    <table border="1">

        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Prioridad</th>
            <th>Fecha de creación</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>

        <?php

            foreach ($_SESSION["tareas"][$usuario] as $indice => $objeto) {

                // Recuperamos el objeto
                $tarea = unserialize($objeto);

                // Aplicamos los filtros
                if ($filtro == "pendientes" && $tarea->getCompletada()) {
                    continue;
                }

                if ($filtro == "completadas" && !$tarea->getCompletada()) {
                    continue;
                }

        ?>

            <tr>
                <td><?= $tarea->getId() ?></td>

                <td>
                    <a href="principal.php?id=<?= $indice ?>&filtro=<?= urlencode($filtro) ?>">
                        <?= htmlspecialchars($tarea->getTitulo()) ?>
                    </a>
                </td>

                <td><?= $tarea->getPrioridad() ?></td>

                <td><?= date("d/m/Y H:i:s", $tarea->getFechaCreacion()) ?></td>

                <td>
                    <?= $tarea->getCompletada() ? "Completada" : "Pendiente" ?>
                </td>

                <td>

                    <form action="principal.php" method="POST">

                        <input type="hidden" name="indice" value="<?= $indice ?>">

                        <?php if (!$tarea->getCompletada()) { ?>

                            <input type="submit" name="completar" value="Completar">

                        <?php } ?>

                        <input type="submit" name="eliminar" value="Eliminar">

                    </form>

                </td>
            </tr>

        <?php } ?>

    </table>

    <?php

        if (count($_SESSION["tareas"][$usuario]) == 0) {
            echo "<p>No tienes tareas registradas.</p>";
        }

    ?>

    <h2>Descripción de la tarea</h2>

    <?php

        if ($seleccionada != null) {

            echo "<strong>" . htmlspecialchars($seleccionada->getTitulo()) . "</strong>: ";
            echo htmlspecialchars($seleccionada->getDescripcion());

        } else {

            echo "Selecciona una tarea para ver su descripción";

        }

    ?>

    <hr>

    <form action="cerrarSesion.php" method="POST">
        <input type="submit" value="Cerrar sesión">
    </form>

</body>
</html>
<?php
session_start();
?>
<html>
<head>
<title>Listado jugadores</title>
</head>
<body>
<h1>Listado jugadores</h1>

<?php
$filtro = $_GET['nacionalidad'] ?? '';
if ($_SESSION['lista_jugadores']) {
    echo "<ul>";
    # Mostrar el listado de jugadores
    foreach ($_SESSION['lista_jugadores'] as $posicion => $jugador) {

        if ($filtro == "" || stripos($jugador['nacionalidad'], $filtro) !== false) {

            echo "<li>" . $jugador['nom'] . " : " . $jugador['nacionalidad'];
            echo " [ <a href='show_player.php?id=$posicion'>Detalles</a> ]";
            echo " [ <a href='edit_player.php?id=$posicion'>Modificar</a> ]";
            echo " [ <a href='del_player.php?id=$posicion'>Borrar</a> ]";
            echo "</li>";
        }
    }
    echo "</ul>";

} else {

    echo "Lista de jugadores vacía.";
}

?>

<a href="index.php">Inicio</a> |
<a href="add_player.php">Añadir jugador</a> |
<a href="reset.php">Borrar lista</a>

<br><br>

<form action="index.php" method="GET">
    <input type="text" name="nacionalidad" placeholder="Filtrar por nacionalidad">
    <button type="submit">Buscar</button>
</form>

</body>
</html>

<?php
$conex = mysqli_connect("localhost", "root", "mamimechi", "pernambucanos");
if (!$conex) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>

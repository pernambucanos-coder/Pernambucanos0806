<?php
include("con_db.php");

if (isset($_POST['enviar'])) {
    if (!empty($_POST['nombre']) && !empty($_POST['email'])) {
        $name = trim($_POST['nombre']);
        $email = trim($_POST['email']);
        $mensaje = trim($_POST['mensaje']);

        $consulta = "INSERT INTO datos(Nombre_U, Email_U, Mensaje_U) VALUES ('$name', '$email', '$mensaje')";
        $ejecutarInsertar = mysqli_query($conex, $consulta);

        if ($ejecutarInsertar) {
            echo "<script>alert('Mensaje enviado correctamente');</script>";
        } else {
            echo "<script>alert('Error al enviar mensaje');</script>";
        }
    } else {
        echo "<script>alert('Por favor completa todos los campos');</script>";
    }
}
?>
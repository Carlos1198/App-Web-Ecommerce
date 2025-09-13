<?php

    session_start();
    include 'condb.php';

    $correor = $_POST['correor'];
    $contrasenar = $_POST['contrasenar'];
    $contrasenar = hash('sha256', $contrasenar);

    $validar_login = mysqli_query($conexion, "SELECT * FROM usuarios WHERE correor = '$correor' and contrasenar = '$contrasenar'");

    if(mysqli_num_rows($validar_login) > 0) {
        $_SESSION['usuario'] = $correor;
        header("location: index.php");
        exit;
    }
    else {
        echo '<script> alert("Usuario no registrado"); window.location = "login.php"; </script>';
        exit;
    }

?>
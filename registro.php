<?php
    include 'condb.php';

    //Variables para insertar datos desde login.php
    $nombrer = $_POST['nombrer'];
    $usuarior = $_POST['usuarior'];
    $correor = $_POST['correor'];
    $contrasenar = $_POST['contrasenar'];
    $repcontrasenar = $_POST['repcontrasenar'];
    $contrasenar = hash('sha256', $contrasenar);
    $repcontrasenar = hash('sha256', $repcontrasenar);

    //Insertar nuevos datos desde login.php
    $insertar = "INSERT INTO usuarios(nombrer, usuarior, correor, contrasenar, repcontrasenar)
                 VALUES ('$nombrer','$usuarior','$correor','$contrasenar','$repcontrasenar')";

    //Verificar correo electronico repetido en nuevos registros
    $verificarcorreo = mysqli_query($conexion, "SELECT * FROM usuarios WHERE correor='$correor'");

    if (mysqli_num_rows($verificarcorreo) > 0) {
        echo '<script> alert("Correo electrónico ya registrado"); window.location = "login.php"; </script>';
        exit();
    }

    //Verificar nombre de usuario repetido en nuevos registros
    $verificarusuario = mysqli_query($conexion, "SELECT * FROM usuarios WHERE usuarior='$usuarior'");

    if (mysqli_num_rows($verificarusuario) > 0) {
        echo '<script> alert("Nombre de usuario ya registrado"); window.location = "login.php"; </script>';
        exit();
    }

    //Ejecutar las insersiones de datos desde login.php
    $ejecutar = mysqli_query($conexion, $insertar);

    //Verificar las insersiones en la base de datos
    if ($ejecutar) {
        echo '<script> alert("Registro exitoso"); window.location = "login.php"; </script>';
    }
    else {
        echo '<script> alert("Error al registrar"); window.location = "login.php"; </script>';
    }

    //Cerrar la conexión con la base de datos
    mysqli_close($conexion);
?>
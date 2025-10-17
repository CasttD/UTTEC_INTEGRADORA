<?php
/* INGRESAR SESIONES AQUI */
include "../ADMIN/CONEXION/CONEXION.PHP";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="initial-scale=1.0, width=device-width" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./STYLES/STYLES_LOGIN.CSS">
    <title>GATEKEEP</title>
</head>

<body>
    <div class="contenedor-login">
        <div class="contenedor-slider">
            <div class="slider">
                <div class="slide fade">
                    <img src="./IMG/img-slider-login-1.png" alt="">
                    <div class="contenido-slider">
                        <div class="logo">
                            <!-- NOTA PEDIR LOGO :3-->
                            <!-- INGRESAR LOGO AQUI :3-->
                            <a href="../index.php"><img src="logo.png" alt=""></a>
                        </div>
                    </div>
                </div>
                <div class="slide fade">
                    <img src="./IMG/img-slider-login-23.png" alt="">
                    <div class="contenido-slider">
                        <div class="logo">
                            <a href="../index.php"><img src="" alt=""></a>
                        </div>
                    </div>
                </div>
            </div>
            <a class="prev"><i class="fas fa-chevron-left"></i></a>
            <a class="next"><i class="fas fa-chevron-right"></i></a>
            <div class="dots">
            </div>
        </div>
        <div class="contenedor-texto">
            <div class="contenedor-form">
                <h1 class="titulo">¡BIENVENIDO A GATEKEEP!</h1>
                <!-- ALCHILE NOSE QUE PONER AQUI :3-->
                <p class="descripcion"></p>
                <ul class="tabs-links">
                    <li class="tab-link active">Iniciar Sesión</li>
                </ul>
                <?php include "./PHP_LOGIN/LOGIN_DB.PHP"; ?>
                <form action="" method="POST" id="formLogin" class="formulario active">
                    <input type="text" placeholder="Correo electrónico" class="input-text" name="email">
                    <div class="grupo-input">
                        <input type="password" placeholder="Contraseña" name="password" class="input-text clave">
                        <button type="button" class="icono fas fa-eye mostrarClave"></button>
                    </div>
                    <a href="#" class="link">¿Ovidaste tu contraseña?</a>
                    <input type="submit" class="btn" value="ingresar" name="btningresar" class="btn" id="btnLogin">
                </form>

            </div>
        </div>
    </div>

    <script src="./JS/SCRIPT_LOGIN.JS"></script>

</body>

</html>
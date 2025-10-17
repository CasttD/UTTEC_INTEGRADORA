<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./STYLES/STYLE_SIDEBAR.CSS">
    <title>GATEKEEP</title>
</head>

<body>

    <aside class="sidebar">
        <img src="https://cdn-icons-png.flaticon.com/512/5968/5968705.png" alt="Logo" class="sidebar__logo">
        <ul>
            <li id="menuInicio">
                <img src="https://cdn-icons-png.flaticon.com/512/1828/1828673.png" class="sidebar__icon" alt="Inicio">
                <span class="sidebar__text">Inicio</span>
            </li>
            <li id="menuRegistro">
                <img src="https://cdn-icons-png.flaticon.com/512/1828/1828859.png" class="sidebar__icon" alt="Formularios">
                <span class="sidebar__text">Registro Vehículos</span>
            </li>
            <li id="*">
                <img src="https://cdn-icons-png.flaticon.com/512/1828/1828640.png" class="sidebar__icon" alt="Campañas">
                <span class="sidebar__text">Alertas</span>
            </li>
            <li id="*">
                <img src="https://cdn-icons-png.flaticon.com/512/3524/3524636.png" class="sidebar__icon" alt="Configuración">
                <span class="sidebar__text">Configuración</span>
            </li>
        </ul>
    </aside>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.getElementById("menuInicio").addEventListener("click", function() {
                window.location.href = "../INICIO/INICIO.PHP";
            });

            document.getElementById("menuRegistro").addEventListener("click", function() {
                window.location.href = "../REGISTRO/REGISTRO_VEHICULAR.PHP";
            });

            document.getElementById("menuCampañas").addEventListener("click", function() {
                window.location.href = "CAMPANAS.PHP";
            });

            document.getElementById("menuConfiguracion").addEventListener("click", function() {
                window.location.href = "CONFIGURACION.PHP";
            });
        });
    </script>
</body>

</html>
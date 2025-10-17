<?php include '../SIDEBAR/SIDEBAR.PHP'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../SIDEBAR/STYLES/STYLE_SIDEBAR.CSS">
    <link rel="stylesheet" href="./STYLE/STYLE_VEHICULAR.CSS">
    <title>Document</title>
</head>

<body>
    <main class="main">
        <div class="topbar">
            <h1>REGISTRO DE VEHÍCULOS</h1>
            <div class="topbar__profile">
                <p>user</p>
                <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Perfil">
            </div>
        </div>

        <div class="content">
            <div class="card" id="contenidoDinamico">
                <div class="container-form">
                    <form id="registroForm" action="./PHP_VEHICULAR/REGISTRO_VEHICULAR.PHP" method="POST" class="form" novalidate>
                        <h3>Registro de Usuario Vehicular</h3>
                        <p>Por favor, completa los siguientes campos para registrar tu vehículo.</p>

                        <!-- Fila 1 -->
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nombre">Nombre:</label>
                                <input type="text" id="nombre" name="nombre" class="box" required>
                                <div class="error" id="error-nombre"></div>
                            </div>
                            <div class="form-group">
                                <label for="apellido_paterno">Apellido Paterno:</label>
                                <input type="text" id="apellido_paterno" name="apellido_paterno" class="box" required>
                                <div class="error" id="error-apellido_paterno"></div>
                            </div>
                            <div class="form-group">
                                <label for="apellido_materno">Apellido Materno:</label>
                                <input type="text" id="apellido_materno" name="apellido_materno" class="box" required>
                                <div class="error" id="error-apellido_materno"></div>
                            </div>
                        </div>

                        <!-- Fila 2 -->
                        <div class="form-row">
                            <div class="form-group">
                                <label for="genero">Género:</label>
                                <select id="genero" name="genero" class="box" required>
                                    <option value="">Seleccione</option>
                                    <option value="masculino">Masculino</option>
                                    <option value="femenino">Femenino</option>
                                    <option value="otro">Otro</option>
                                </select>
                                <div class="error" id="error-genero"></div>
                            </div>
                            <div class="form-group">
                                <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
                                <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" class="box" required>
                                <div class="error" id="error-fecha_nacimiento"></div>
                            </div>
                            <div class="form-group">
                                <label for="telefono">Teléfono:</label>
                                <input type="text" id="telefono" name="telefono" class="box" required>
                                <div class="error" id="error-telefono"></div>
                            </div>
                        </div>

                        <!-- Campos de ancho completo -->
                        <div class="form-group-full">
                            <label for="matricula_alumno">Matrícula de Alumno:</label>
                            <input type="text" id="matricula_alumno" name="matricula_alumno" class="box" required>
                            <div class="error" id="error-matricula_alumno"></div>
                        </div>
                        <div class="form-group-full">
                            <label for="vin">VIN:</label>
                            <input type="text" id="vin" name="vin" class="box" required maxlength="17">
                            <div class="error" id="error-vin"></div>
                        </div>
                        <div class="form-group-full">
                            <label for="modelo">Modelo:</label>
                            <input type="text" id="modelo" name="modelo" class="box" required>
                            <div class="error" id="error-modelo"></div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="anio">Año:</label>
                                <input type="number" id="anio" name="anio" class="box" required>
                                <div class="error" id="error-anio"></div>
                            </div>
                            <div class="form-group">
                                <label for="color">Color:</label>
                                <input type="text" id="color" name="color" class="box" required>
                                <div class="error" id="error-color"></div>
                            </div>
                            <div class="form-group">
                                <label for="numero_placas">Número de Placas:</label>
                                <input type="text" id="numero_placas" name="numero_placas" class="box" required>
                                <div class="error" id="error-numero_placas"></div>
                            </div>
                        </div>

                        <div class="form-group-full">
                            <label for="carroceria">Carrocería:</label>
                            <select id="carroceria" name="carroceria" class="box" required>
                                <option value="">Seleccione</option>
                                <option value="sedan">Sedán</option>
                                <option value="suv">SUV</option>
                                <option value="camioneta">Camioneta</option>
                                <option value="coupe">Coupé</option>
                                <option value="convertible">Convertible</option>
                                <option value="hatchback">Hatchback</option>
                                <option value="minivan">Minivan</option>
                                <option value="pickup">Pickup</option>
                                <option value="van">Van</option>
                                <option value="otro">Otro</option>
                            </select>
                            <div class="error" id="error-carroceria"></div>
                        </div>

                        <input type="submit" value="Registrar Vehículo" class="submit">
                        <div id="mensaje-general"></div>
                    </form>
                </div>

            </div>
        </div>

    </main>
</body>
<script src="./JS/SCRIPT_VEHICULAR.JS"></script>

</html>
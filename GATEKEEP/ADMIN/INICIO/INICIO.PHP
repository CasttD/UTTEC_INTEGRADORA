<?php include '../SIDEBAR/SIDEBAR.PHP'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../SIDEBAR/STYLES/STYLE_SIDEBAR.CSS">
    <link rel="stylesheet" href="./STYLES/INICIO.CSS">
    <title>INICIO</title>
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
                <table id="tablaAutos">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Apellido Paterno</th>
                            <th>Matrícula</th>
                            <th>Modelo</th>
                            <th>Color</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>

                <!-- MODAL -->
                <div class="modal" id="modalAuto">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2>Detalles del Automóvil</h2>
                            <button id="btnCerrar" style="font-size:18px;">✖</button>
                        </div>

                        <div class="modal-body">
                            <form id="formAuto">
                                <input type="hidden" name="id" id="id">

                                <div class="form-row">
                                    <label>Nombre</label>
                                    <input type="text" name="nombre" id="nombre">
                                </div>

                                <div class="form-row">
                                    <label>Apellido Paterno</label>
                                    <input type="text" name="apellido_paterno" id="apellido_paterno">
                                </div>

                                <div class="form-row">
                                    <label>Apellido Materno</label>
                                    <input type="text" name="apellido_materno" id="apellido_materno">
                                </div>

                                <div class="form-row">
                                    <label>Género</label>
                                    <input type="text" name="genero" id="genero">
                                </div>

                                <div class="form-row">
                                    <label>Fecha de nacimiento</label>
                                    <input type="date" name="fecha_nacimiento" id="fecha_nacimiento">
                                </div>

                                <div class="form-row">
                                    <label>Teléfono</label>
                                    <input type="text" name="telefono" id="telefono">
                                </div>

                                <div class="form-row">
                                    <label>Matrícula</label>
                                    <input type="text" name="matricula_alumno" id="matricula_alumno">
                                </div>

                                <div class="form-row">
                                    <label>VIN</label>
                                    <input type="text" name="vin" id="vin">
                                </div>

                                <div class="form-row">
                                    <label>Modelo</label>
                                    <input type="text" name="modelo" id="modelo">
                                </div>

                                <div class="form-row">
                                    <label>Año</label>
                                    <input type="number" name="anio" id="anio">
                                </div>

                                <div class="form-row">
                                    <label>Color</label>
                                    <input type="text" name="color" id="color">
                                </div>

                                <div class="form-row">
                                    <label>Número de placas</label>
                                    <input type="text" name="numero_placas" id="numero_placas">
                                </div>

                                <div class="form-row">
                                    <label>Carrocería</label>
                                    <input type="text" name="carroceria" id="carroceria">
                                </div>
                            </form>
                        </div>
                        <br>

                        <div class="modal-footer">
                            <button class="btn-danger" id="btnEliminar">Eliminar</button>
                            <button class="btn-primary" id="btnGuardar">Guardar Cambios</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="./JS/SRIPT_INICIO.JS"></script>
</body>

</html>
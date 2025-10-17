document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("registroForm");
    const mensajeGeneral = document.getElementById("mensaje-general");

    // Expresiones regulares
    const soloLetras = /^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/;
    const soloNumeros = /^[0-9]+$/;
    const vinRegex = /^[A-HJ-NPR-Z0-9]{17}$/i;
    const placasRegex = /^[A-Z0-9-]{5,10}$/i;

    // Mostrar errores
    const mostrarError = (campo, mensaje) => {
        const errorEl = document.getElementById(`error-${campo}`);
        if (errorEl) errorEl.textContent = mensaje;
    };

    // Limpiar errores
    const limpiarError = (campo) => {
        const errorEl = document.getElementById(`error-${campo}`);
        if (errorEl) errorEl.textContent = "";
    };

    // Validación local
    const validarCampoLocal = (campo, valor) => {
        if (!valor) return "Campo obligatorio.";

        switch (campo) {
            case "nombre":
            case "apellido_paterno":
            case "apellido_materno":
                if (!soloLetras.test(valor)) return "Solo se permiten letras.";
                break;

            case "telefono":
                if (!soloNumeros.test(valor) || valor.length < 8) return "Número no válido.";
                break;

            case "vin":
                if (!vinRegex.test(valor)) return "El VIN debe tener 17 caracteres válidos.";
                break;

            case "anio":
                const anioActual = new Date().getFullYear();
                if (!soloNumeros.test(valor) || valor < 1980 || valor > anioActual + 1)
                    return "Año no válido.";
                break;

            case "color":
                if (!soloLetras.test(valor)) return "Solo letras permitidas.";
                break;

            case "numero_placas":
                if (!placasRegex.test(valor)) return "Placas no válidas.";
                break;
        }

        return ""; 
    };

    // Campos a validar
    const campos = [
        "nombre", "apellido_paterno", "apellido_materno",
        "telefono", "vin", "anio", "color", "numero_placas", "matricula_alumno"
    ];

    // Validación en tiempo real
    campos.forEach(campo => {
        const input = document.getElementById(campo);
        if (!input) return;

        input.addEventListener("input", async () => {
            const valor = input.value.trim();
            limpiarError(campo);

            // Validación local
            const errorLocal = validarCampoLocal(campo, valor);
            if (errorLocal) {
                mostrarError(campo, errorLocal);
                return;
            }

            // Validación en servidor (solo para ciertos campos)
            if (["vin", "matricula_alumno", "numero_placas"].includes(campo)) {
                try {
                    const respuesta = await fetch("./PHP_VEHICULAR/VALIDAR_CAMPOS.PHP", {
                        method: "POST",
                        headers: { "Content-Type": "application/x-www-form-urlencoded" },
                        body: `campo=${campo}&valor=${encodeURIComponent(valor)}`
                    });

                    const data = await respuesta.json();

                    if (data.existe) {
                        mostrarError(campo, `${campo.replace("_", " ")} ya está registrado.`);
                    }
                } catch (err) {
                    console.error("Error al validar campo en servidor:", err);
                }
            }
        });
    });

    // Envío del formulario
    form.addEventListener("submit", async (e) => {
        e.preventDefault();
        mensajeGeneral.textContent = "";
        mensajeGeneral.style.color = "";

        const formData = new FormData(form);

        try {
            const respuesta = await fetch(form.action, {
                method: "POST",
                body: formData
            });

            const data = await respuesta.json();

            if (data.status === "success") {
                mensajeGeneral.textContent = data.message;
                mensajeGeneral.style.color = "green";
                form.reset();

                // Limpiar errores tras éxito
                campos.forEach(campo => limpiarError(campo));
            } else {
                mensajeGeneral.textContent = data.message;
                mensajeGeneral.style.color = "red";
            }

        } catch (error) {
            console.error("Error al enviar formulario:", error);
            mensajeGeneral.textContent = "Error al conectar con el servidor.";
            mensajeGeneral.style.color = "red";
        }
    });
});

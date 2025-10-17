// ====================== CONFIGURACIÓN DE API ======================
const API_URLS = {
    get: './PHP_INICIO/OBTENER_USUARIOS.PHP',
    edit: './PHP_INICIO/EDITAR_USUARIO.PHP',
    delete: './PHP_INICIO/ELIMINAR_USUARIO.PHP'
};

// ====================== ELEMENTOS DEL DOM ======================
const tablaAutos = document.querySelector("#tablaAutos tbody");
const modal = document.querySelector("#modalAuto");
const form = document.querySelector("#formAuto");
const btnCerrar = document.querySelector("#btnCerrar");
const btnGuardar = document.querySelector("#btnGuardar");
const btnEliminar = document.querySelector("#btnEliminar");

// ====================== FUNCIONES MODAL ======================
const abrirModal = () => modal.style.display = "flex";
const cerrarModal = () => modal.style.display = "none";

btnCerrar.onclick = cerrarModal;
window.onclick = e => { if (e.target === modal) cerrarModal(); };

// ====================== CARGAR AUTOMÓVILES ======================
async function cargarAutos() {
    try {
        const res = await fetch(API_URLS.get);
        const autos = await res.json();

        if (!autos.length) {
            tablaAutos.innerHTML = `<tr><td colspan="7">No hay automóviles registrados.</td></tr>`;
            return;
        }

        tablaAutos.innerHTML = autos.map(a => `
            <tr data-id="${a.id}">
                <td>${a.id}</td>
                <td>${a.nombre}</td>
                <td>${a.apellido_paterno}</td>
                <td>${a.matricula_alumno}</td>
                <td>${a.modelo}</td>
                <td>${a.color}</td>
                <td><button class="btn-info btnVer">Ver</button></td>
            </tr>
        `).join("");
    } catch (error) {
        tablaAutos.innerHTML = `<tr><td colspan="7" style="color:red;">Error al cargar datos</td></tr>`;
        console.error(error);
    }
}

// ====================== VER / EDITAR ======================
tablaAutos.addEventListener("click", async e => {
    if (!e.target.classList.contains("btnVer")) return;
    const id = e.target.closest("tr").dataset.id;

    try {
        const res = await fetch(`${API_URLS.get}?id=${id}`);
        const a = await res.json();

        for (const campo in a) {
            if (form[campo]) form[campo].value = a[campo];
        }

        abrirModal();
    } catch (error) {
        alert("Error al obtener datos del automóvil");
        console.error(error);
    }
});

// ====================== GUARDAR CAMBIOS ======================
btnGuardar.addEventListener("click", async () => {
    const datos = new FormData(form);
    try {
        const res = await fetch(API_URLS.edit, { method: "POST", body: datos });
        const text = await res.text();
        alert(text);
        cerrarModal();
        cargarAutos();
    } catch {
        alert("Error al guardar los cambios.");
    }
});

// ====================== ELIMINAR ======================
btnEliminar.addEventListener("click", async () => {
    if (!confirm("¿Seguro que deseas eliminar este automóvil?")) return;
    const id = form.id.value;

    try {
        const res = await fetch(API_URLS.delete, {
            method: "POST",
            body: new URLSearchParams({ id })
        });
        const text = await res.text();
        alert(text);
        cerrarModal();
        cargarAutos();
    } catch {
        alert("Error al eliminar el automóvil.");
    }
});

document.addEventListener("DOMContentLoaded", cargarAutos);

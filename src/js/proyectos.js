import { peticionAPI } from "./api.js";
import { cargarTarjetas } from "./tarjetas.js";
import { cargarMiembros } from "./miembros.js";

const listaPropios = document.getElementById("listaPropios");
const listaCompartidos = document.getElementById("listaCompartidos");
const nombreProyecto = document.getElementById("nombreProyecto");
const badgeProyecto = document.getElementById("badgeProyecto");
const descripcionProyecto = document.getElementById("descripcionProyecto");
const sinProyectos = document.getElementById("sinProyectos");
const contenidoProyecto = document.getElementById("contenidoProyecto");
const modalNuevoProyecto = document.getElementById("modalNuevoProyecto");
const formNuevoProyecto = document.getElementById("formNuevoProyecto");
const nombreNuevo = document.getElementById("nombreNuevo");
const descripcionNuevo = document.getElementById("descripcionNuevo");
const errorNuevoProyecto = document.getElementById("errorNuevoProyecto");
const botonBorrarProyecto = document.getElementById("botonBorrarProyecto");
const barraLateral = document.getElementById('barraLateral');
const botonCrearTarjeta = document.getElementById('botonCrearTarjeta');
const botonInvitar = document.getElementById("botonInvitar");
const botonAbandonarProyecto = document.getElementById("botonAbandonarProyecto");

let proyectoActual = null;

function abrirProyecto(proyecto, esPropio, etiquetaEnlace) {
  const anteriorActivo = document.querySelector(".nav-link.active");
  if (anteriorActivo) {
    anteriorActivo.classList.remove("active");
  }

  etiquetaEnlace.classList.add("active");

  nombreProyecto.textContent = proyecto.nombre;
  descripcionProyecto.textContent = proyecto.descripcion || "Sin descripción";
  badgeProyecto.classList.toggle("d-none", !esPropio);
  proyectoActual = proyecto;
  botonBorrarProyecto.classList.toggle("d-none", !esPropio);
  botonCrearTarjeta.classList.toggle("d-none", !esPropio);
    botonInvitar.classList.toggle("d-none", !esPropio);
      botonAbandonarProyecto.classList.toggle("d-none", esPropio);
  bootstrap.Offcanvas.getInstance(barraLateral)?.hide();
  cargarTarjetas(proyecto.id, esPropio);
  cargarMiembros(proyecto.id);
}

function crearEnlace(proyecto, esPropio) {
  const etiquetaEnlace = document.createElement("a");
  etiquetaEnlace.href = "#";
  etiquetaEnlace.className = "nav-link";
  etiquetaEnlace.textContent = proyecto.nombre; 
  etiquetaEnlace.dataset.id = proyecto.id;

  etiquetaEnlace.addEventListener("click", (evento) => {
    evento.preventDefault();
    abrirProyecto(proyecto, esPropio, etiquetaEnlace);
  });
  return etiquetaEnlace;
}

async function cargarProyectos() {
  try {
    const datos = await peticionAPI("/api/proyectos.php");
    listaPropios.replaceChildren();
    listaCompartidos.replaceChildren();

    for (const proyecto of datos.propios) {
      listaPropios.append(crearEnlace(proyecto, true));
    }

    for (const proyecto of datos.compartidos) {
      const etiquetaEnlace = crearEnlace(proyecto, false);
      const icono = document.createElement("i");
      icono.className = "bi bi-people me-2";
      etiquetaEnlace.prepend(icono);
      listaCompartidos.append(etiquetaEnlace);
    }

    const primerEnlace =
      listaPropios.firstElementChild ?? listaCompartidos.firstElementChild;
    const hayProyectos = primerEnlace !== null;

    sinProyectos.classList.toggle("d-none", hayProyectos);
    contenidoProyecto.classList.toggle("d-none", !hayProyectos);

    if (primerEnlace) {
      primerEnlace.click();
    }
  } catch (error) {
    console.error(error);
  }
}

formNuevoProyecto.addEventListener("submit", async (evento) => {
  evento.preventDefault();
  errorNuevoProyecto.classList.add("d-none");

  try {
    const nuevo = await peticionAPI("/api/proyectos.php", "POST", {
      nombre: nombreNuevo.value,
      descripcion: descripcionNuevo.value,
    });

    bootstrap.Modal.getInstance(modalNuevoProyecto).hide();
    formNuevoProyecto.reset();

    await cargarProyectos();
    listaPropios.querySelector(`[data-id="${nuevo.id}"]`).click();
  } catch (error) {
    errorNuevoProyecto.textContent = error.message;
    errorNuevoProyecto.classList.remove("d-none");
  }
});

botonBorrarProyecto.addEventListener('click', async () => {
    const confirmado = confirm(`Borrar "${proyectoActual.nombre}"? Se borrarán también sus tarjetas.`);
    if (!confirmado) {
        return;
    }

    try {
        await peticionAPI('/api/proyectos.php', 'DELETE', { id: proyectoActual.id });
        await cargarProyectos();
    } catch (error) {
        alert(error.message);
    }
});

botonAbandonarProyecto.addEventListener('click', async () => {
    const confirmado = confirm(`¿Abandonar "${proyectoActual.nombre}"? Dejarás de verlo hasta que te vuelvan a invitar.`);
    if (!confirmado) {
        return;
    }

    try {
        await peticionAPI('/api/abandonar.php', 'DELETE', { proyecto: proyectoActual.id });
        await cargarProyectos();
    } catch (error) {
        alert(error.message);
    }
});


cargarProyectos();

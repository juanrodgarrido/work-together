import { peticionAPI } from "./api.js";

const formInvitar = document.getElementById("formInvitar");
const emailInvitar = document.getElementById("emailInvitar");
const errorInvitar = document.getElementById("errorInvitar");
const listaMiembros = document.getElementById("listaMiembros");

let idProyectoAbierto = null;

function crearFilaMiembro(persona, esOrganizador) {
  const fila = document.createElement("div");
  fila.className = "d-flex align-items-center gap-2";

  const avatar = document.createElement("span");
  avatar.className =
    "avatar rounded-circle bg-primary-subtle text-primary-emphasis small fw-semibold d-inline-flex align-items-center justify-content-center flex-shrink-0";
  avatar.textContent = persona.nombre[0].toUpperCase();

  const textos = document.createElement("div");
  textos.className = "flex-grow-1 lh-sm";

  const nombre = document.createElement("div");
  nombre.className = "fw-medium";
  nombre.textContent = persona.nombre;

  const email = document.createElement("div");
  email.className = "small text-secondary text-break";
  email.textContent = persona.email;

  textos.append(nombre, email);
  fila.append(avatar, textos);

  if (esOrganizador) {
    const badge = document.createElement("span");
    badge.className =
      "badge rounded-pill bg-primary-subtle text-primary-emphasis";
    badge.textContent = "Organizador";
    fila.append(badge);
  } else {
    const botonQuitar = document.createElement("button");
    botonQuitar.type = "button";
    botonQuitar.className = "btn btn-sm btn-link text-secondary";
    botonQuitar.setAttribute("aria-label", `Quitar a ${persona.nombre}`);

    const icono = document.createElement("i");
    icono.className = "bi bi-x";

    botonQuitar.addEventListener("click", async () => {
      const confirmado = confirm(`¿Quitar a ${persona.nombre} del proyecto?`);
      if (!confirmado) {
        return;
      }

      errorInvitar.classList.add("d-none");

      try {
        await peticionAPI("/api/miembros.php", "DELETE", {
          proyecto: idProyectoAbierto,
          miembro: persona.id,
        });

        cargarMiembros(idProyectoAbierto);
      } catch (error) {
        errorInvitar.textContent = error.message;
        errorInvitar.classList.remove("d-none");
      }
    });

    botonQuitar.append(icono);
    fila.append(botonQuitar);
  }

  return fila;
}

export async function cargarMiembros(idProyecto) {
  idProyectoAbierto = idProyecto;
  errorInvitar.classList.add("d-none");
  formInvitar.reset();

  try {
    const datos = await peticionAPI(`/api/miembros.php?proyecto=${idProyecto}`);
    listaMiembros.replaceChildren(crearFilaMiembro(datos.organizador, true));

    for (const miembro of datos.miembros) {
      listaMiembros.append(crearFilaMiembro(miembro, false));
    }
  } catch (error) {
    console.error(error);
  }
}

formInvitar.addEventListener("submit", async (evento) => {
  evento.preventDefault();
  errorInvitar.classList.add("d-none");

  try {
    await peticionAPI("/api/miembros.php", "POST", {
      proyecto: idProyectoAbierto,
      email: emailInvitar.value,
    });

    formInvitar.reset();
    cargarMiembros(idProyectoAbierto);
  } catch (error) {
    errorInvitar.textContent = error.message;
    errorInvitar.classList.remove("d-none");
  }
});

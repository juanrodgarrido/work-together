import { peticionAPI } from "./api.js";
let idProyectoAbierto = null;

const formNuevaTarjeta = document.getElementById("formNuevaTarjeta");
const errorNuevaTarjeta = document.getElementById("errorNuevaTarjeta");
const tituloTarjetaNueva = document.getElementById("tituloTarjetaNueva");
const modalNuevaTarjeta = document.getElementById("modalNuevaTarjeta");
const descripcionTarjetaNueva = document.getElementById(
  "descripcionTarjetaNueva",
);

export async function cargarTarjetas(idProyecto) {
  idProyectoAbierto = idProyecto;

  try {
    const tarjetas = await peticionAPI(
      `/api/tarjetas.php?proyecto=${idProyecto}`,
    );

    for (const cadaColumna of document.querySelectorAll(".tarjetas")) {
      cadaColumna.replaceChildren();
    }

    for (const tarjeta of tarjetas) {
      const columna = document.querySelector(
        `[data-columna="${tarjeta.columna}"]`,
      );
      columna.querySelector(".tarjetas").append(crearTarjeta(tarjeta));
    }

    for (const columna of document.querySelectorAll("[data-columna]")) {
      const numero = columna.querySelector(".tarjetas").children.length;
      columna.querySelector(".contador").textContent = numero;
    }
  } catch (error) {
    console.error(error);
  }
}

function crearTarjeta(tarjeta) {
  const articulo = document.createElement("article");
  articulo.className = "card";
  articulo.dataset.id = tarjeta.id;

  const cuerpo = document.createElement("div");
  cuerpo.className = "card-body";

  const titulo = document.createElement("p");
  titulo.className = "small fw-medium mb-0";
  titulo.textContent = tarjeta.titulo;

  cuerpo.append(titulo);
  articulo.append(cuerpo);
  return articulo;
}

formNuevaTarjeta.addEventListener("submit", async (evento) => {
  evento.preventDefault();
  errorNuevaTarjeta.classList.add("d-none");

  try {
     await peticionAPI("/api/tarjetas.php", "POST", {
      proyecto: idProyectoAbierto,
      titulo: tituloTarjetaNueva.value,
      descripcion: descripcionTarjetaNueva.value,
    });

    bootstrap.Modal.getInstance(modalNuevaTarjeta).hide();
    formNuevaTarjeta.reset();
    await cargarTarjetas(idProyectoAbierto);
  } catch (error) {
    errorNuevaTarjeta.textContent = error.message;
    errorNuevaTarjeta.classList.remove("d-none");
  }
});

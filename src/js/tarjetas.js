import { peticionAPI } from "./api.js";
let idProyectoAbierto = null;
let esPropioAbierto = false;
let tarjetaAbierta = null;

const formNuevaTarjeta = document.getElementById("formNuevaTarjeta");
const errorNuevaTarjeta = document.getElementById("errorNuevaTarjeta");
const tituloTarjetaNueva = document.getElementById("tituloTarjetaNueva");
const modalNuevaTarjeta = document.getElementById("modalNuevaTarjeta");
const descripcionTarjetaNueva = document.getElementById(
  "descripcionTarjetaNueva",
);
const encabezadoAbrirTarjeta = document.getElementById(
  "encabezadoAbrirTarjeta",
);
const errorAbrirTarjeta = document.getElementById("errorAbrirTarjeta");
const tituloAbrirTarjeta = document.getElementById("tituloAbrirTarjeta");
const descripcionAbrirTarjeta = document.getElementById(
  "descripcionAbrirTarjeta",
);
const lecturaAbrirTarjeta = document.getElementById("lecturaAbrirTarjeta");
const modalAbrirTarjeta = document.getElementById("modalAbrirTarjeta");
const formAbrirTarjeta = document.getElementById("formAbrirTarjeta");
const puntoAbrirTarjeta = document.getElementById("puntoAbrirTarjeta");
const columnaAbrirTarjeta = document.getElementById("columnaAbrirTarjeta");
const camposAbrirTarjeta = document.getElementById("camposAbrirTarjeta");
const descripcionLecturaTarjeta = document.getElementById(
  "descripcionLecturaTarjeta",
);
const botonBorrarTarjeta = document.getElementById("botonBorrarTarjeta");
const botonCerrarTarjeta = document.getElementById("botonCerrarTarjeta");
const botonGuardarTarjeta = document.getElementById("botonGuardarTarjeta");

const nombresColumnas = {
  ideas: "Ideas",
  por_hacer: "Por hacer",
  en_ello: "En ello",
  hecho: "Hecho",
};

for (const cadaColumna of document.querySelectorAll(".tarjetas")) {
  new Sortable(cadaColumna, {
    group: "tablero",
    forceFallback: true,
    delay: 150,
    delayOnTouchOnly: true,
    onEnd: async (evento) => {
      if (evento.from === evento.to && evento.oldIndex === evento.newIndex) {
        return;
      }

      actualizarContadores();

      const idTarjeta = evento.item.dataset.id;
      const columna = evento.to.closest("[data-columna]").dataset.columna;
      const orden = evento.newIndex;

      try {
        await peticionAPI("/api/mover.php", "PATCH", {
          id: idTarjeta,
          columna: columna,
          orden: orden,
        });
      } catch (error) {
        alert(error.message);
      }
      cargarTarjetas(idProyectoAbierto, esPropioAbierto);
    },
  });
}

export async function cargarTarjetas(idProyecto, esPropio) {
  idProyectoAbierto = idProyecto;
  esPropioAbierto = esPropio;

  try {
    const tarjetas = await peticionAPI(
      `/api/tarjetas.php?proyecto=${idProyecto}`,
    );

    for (const cadaColumna of document.querySelectorAll(".tarjetas")) {
      cadaColumna.replaceChildren();
      Sortable.get(cadaColumna).option("disabled", !esPropio);
    }

    for (const tarjeta of tarjetas) {
      const columna = document.querySelector(
        `[data-columna="${tarjeta.columna}"]`,
      );
      columna.querySelector(".tarjetas").append(crearTarjeta(tarjeta));
    }

    actualizarContadores();
  } catch (error) {
    console.error(error);
  }
}
function actualizarContadores() {
  for (const columna of document.querySelectorAll("[data-columna]")) {
    const numero = columna.querySelector(".tarjetas").children.length;
    columna.querySelector(".contador").textContent = numero;
  }
}

function crearTarjeta(tarjeta) {
  const articulo = document.createElement("article");
  articulo.className = "card";
  articulo.dataset.id = tarjeta.id;
  articulo.setAttribute("role", "button");

  const cuerpo = document.createElement("div");
  cuerpo.className = "card-body";

  const titulo = document.createElement("p");
  titulo.className = "small fw-medium mb-0";
  titulo.textContent = tarjeta.titulo;

  cuerpo.append(titulo);
  articulo.append(cuerpo);

  articulo.addEventListener("click", () => {
    abrirTarjeta(tarjeta);
  });

  return articulo;
}

function abrirTarjeta(tarjeta) {
  tarjetaAbierta = tarjeta;
  errorAbrirTarjeta.classList.add("d-none");
  tituloAbrirTarjeta.value = tarjeta.titulo;
  descripcionAbrirTarjeta.value = tarjeta.descripcion;
  columnaAbrirTarjeta.textContent = nombresColumnas[tarjeta.columna];
  puntoAbrirTarjeta.className = `punto rounded-circle punto-${tarjeta.columna}`;

  encabezadoAbrirTarjeta.textContent = esPropioAbierto
    ? "Editar tarjeta"
    : tarjeta.titulo;
  descripcionLecturaTarjeta.textContent =
    tarjeta.descripcion || "Sin descripción";
  camposAbrirTarjeta.classList.toggle("d-none", !esPropioAbierto);
  lecturaAbrirTarjeta.classList.toggle("d-none", esPropioAbierto);
  botonBorrarTarjeta.classList.toggle("d-none", !esPropioAbierto);
  botonGuardarTarjeta.classList.toggle("d-none", !esPropioAbierto);
  botonCerrarTarjeta.textContent = esPropioAbierto ? "Cancelar" : "Cerrar";

  bootstrap.Modal.getOrCreateInstance(modalAbrirTarjeta).show();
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
    await cargarTarjetas(idProyectoAbierto, esPropioAbierto);
  } catch (error) {
    errorNuevaTarjeta.textContent = error.message;
    errorNuevaTarjeta.classList.remove("d-none");
  }
});

formAbrirTarjeta.addEventListener("submit", async (evento) => {
  evento.preventDefault();
  errorAbrirTarjeta.classList.add("d-none");

  try {
    await peticionAPI("/api/tarjetas.php", "PATCH", {
      id: tarjetaAbierta.id,
      titulo: tituloAbrirTarjeta.value,
      descripcion: descripcionAbrirTarjeta.value,
    });

    bootstrap.Modal.getInstance(modalAbrirTarjeta).hide();
    await cargarTarjetas(idProyectoAbierto, esPropioAbierto);
  } catch (error) {
    errorAbrirTarjeta.textContent = error.message;
    errorAbrirTarjeta.classList.remove("d-none");
  }
});

botonBorrarTarjeta.addEventListener("click", async () => {
  const confirmado = confirm(`¿Borrar "${tarjetaAbierta.titulo}"?`);
  if (!confirmado) {
    return;
  }

  errorAbrirTarjeta.classList.add("d-none");

  try {
    await peticionAPI("/api/tarjetas.php", "DELETE", { id: tarjetaAbierta.id });

    bootstrap.Modal.getInstance(modalAbrirTarjeta).hide();
    await cargarTarjetas(idProyectoAbierto, esPropioAbierto);
  } catch (error) {
    errorAbrirTarjeta.textContent = error.message;
    errorAbrirTarjeta.classList.remove("d-none");
  }
});

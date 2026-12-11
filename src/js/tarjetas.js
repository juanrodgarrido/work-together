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
const errorAbrirTarjeta = document.getElementById("errorAbrirTarjeta");
const tituloAbrirTarjeta = document.getElementById("tituloAbrirTarjeta");
const descripcionAbrirTarjeta = document.getElementById(
  "descripcionAbrirTarjeta",
);
const modalAbrirTarjeta = document.getElementById("modalAbrirTarjeta");
const formAbrirTarjeta = document.getElementById("formAbrirTarjeta");
const puntoAbrirTarjeta = document.getElementById("puntoAbrirTarjeta");
const columnaAbrirTarjeta = document.getElementById("columnaAbrirTarjeta");

const botonBorrarTarjeta = document.getElementById("botonBorrarTarjeta");
const listaChecklist = document.getElementById("listaChecklist");
const contadorChecklist = document.getElementById("contadorChecklist");
const barraChecklist = document.getElementById("barraChecklist");
const nuevoElemento = document.getElementById("nuevoElemento");
const botonAnadirElemento = document.getElementById("botonAnadirElemento");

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
    filter: ".form-check-input",
    preventOnFilter: false,
    fallbackTolerance: 5,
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

  const cuerpo = document.createElement("div");
  cuerpo.className = "card-body";

  const titulo = document.createElement("p");
  titulo.className = "small fw-medium mb-0";
  titulo.textContent = tarjeta.titulo;

  cuerpo.append(titulo);

  if (tarjeta.descripcion !== "") {
    const descripcion = document.createElement("p");
    descripcion.className = "small  text-secondary mb-0 mt-1";
    descripcion.style.whiteSpace = "pre-line";
    descripcion.textContent = tarjeta.descripcion;
    cuerpo.append(descripcion);
  }

  const total = tarjeta.checklist.length;
  const hechos = tarjeta.checklist.filter((elemento) => elemento.hecho).length;

  if (total > 0) {
    const lista = document.createElement("div");
    lista.className = "d-flex flex-column gap-1 small mt-2";

    for (const elemento of tarjeta.checklist) {
      const grupo = document.createElement("div");
      grupo.className = "form-check mb-0";

      grupo.addEventListener("click", (evento) => {
        evento.stopPropagation();
      });


      const casilla = document.createElement("input");
      casilla.type = "checkbox";
      casilla.className = "form-check-input";
      casilla.id = `tablero-${elemento.id}`;
      casilla.checked = elemento.hecho;

      casilla.addEventListener("change", async () => {
        try {
          await peticionAPI("/api/checklist.php", "PATCH", {
            id: tarjeta.id,
            elemento: elemento.id,
            hecho: casilla.checked,
          });

          cargarTarjetas(idProyectoAbierto, esPropioAbierto);
        } catch (error) {
          casilla.checked = !casilla.checked;
          alert(error.message);
        }
      });

      const etiqueta = document.createElement("label");
      etiqueta.className = "form-check-label";
      etiqueta.htmlFor = casilla.id;
      etiqueta.textContent = elemento.texto;
      etiqueta.classList.toggle("text-decoration-line-through", elemento.hecho);
      etiqueta.classList.toggle("text-secondary", elemento.hecho);

      grupo.append(casilla, etiqueta);
      lista.append(grupo);
    }

    const resumen = document.createElement("div");
    resumen.className =
      "d-flex align-items-center gap-2 small text-secondary mt-2";

    const barra = document.createElement("div");
    barra.className = "progress flex-grow-1";
    barra.style.height = "4px";
    barra.classList.toggle("completa", hechos === total);


    const relleno = document.createElement("div");
    relleno.className = "progress-bar";
    relleno.style.width = `${(hechos / total) * 100}%`;

    const textoResumen = document.createElement("span");
    textoResumen.textContent = `${hechos}/${total}`;

    barra.append(relleno);
    resumen.append(barra, textoResumen);
    cuerpo.append(lista, resumen);
  }

  articulo.append(cuerpo);

   if (esPropioAbierto) {
    articulo.setAttribute("role", "button");
    articulo.addEventListener("click", () => {
      abrirTarjeta(tarjeta);
    });
  }
  

  return articulo;
}

function abrirTarjeta(tarjeta) {
  tarjetaAbierta = tarjeta;
  errorAbrirTarjeta.classList.add("d-none");
  nuevoElemento.value = "";
  tituloAbrirTarjeta.value = tarjeta.titulo;
  descripcionAbrirTarjeta.value = tarjeta.descripcion;
  columnaAbrirTarjeta.textContent = nombresColumnas[tarjeta.columna];
  puntoAbrirTarjeta.className = `punto rounded-circle punto-${tarjeta.columna}`;


  pintarChecklist(tarjeta.checklist);

  bootstrap.Modal.getOrCreateInstance(modalAbrirTarjeta).show();
}

function pintarChecklist(checklist) {
  listaChecklist.replaceChildren();

  for (const elemento of checklist) {
    const fila = document.createElement("div");
    fila.className = "d-flex align-items-center";

    const grupo = document.createElement("div");
    grupo.className = "form-check mb-0";

    const casilla = document.createElement("input");
    casilla.type = "checkbox";
    casilla.className = "form-check-input";
    casilla.id = `elemento-${elemento.id}`;
    casilla.checked = elemento.hecho;

    casilla.addEventListener("change", async () => {
      errorAbrirTarjeta.classList.add("d-none");

      try {
        const checklistNueva = await peticionAPI(
          "/api/checklist.php",
          "PATCH",
          {
            id: tarjetaAbierta.id,
            elemento: elemento.id,
            hecho: casilla.checked,
          },
        );

        tarjetaAbierta.checklist = checklistNueva;
        pintarChecklist(checklistNueva);
        cargarTarjetas(idProyectoAbierto, esPropioAbierto);
      } catch (error) {
        casilla.checked = !casilla.checked;
        errorAbrirTarjeta.textContent = error.message;
        errorAbrirTarjeta.classList.remove("d-none");
      }
    });

    const etiqueta = document.createElement("label");
    etiqueta.className = "form-check-label";
    etiqueta.htmlFor = casilla.id;
    etiqueta.textContent = elemento.texto;
    etiqueta.classList.toggle("text-decoration-line-through", elemento.hecho);
    etiqueta.classList.toggle("text-secondary", elemento.hecho);

    const botonBorrar = document.createElement("button");
    botonBorrar.type = "button";
    botonBorrar.className = "btn btn-sm btn-link text-secondary ms-auto";
    botonBorrar.setAttribute("aria-label", "Borrar elemento");

    botonBorrar.addEventListener("click", async () => {
      errorAbrirTarjeta.classList.add("d-none");

      try {
        const checklistNueva = await peticionAPI(
          "/api/checklist.php",
          "DELETE",
          {
            id: tarjetaAbierta.id,
            elemento: elemento.id,
          },
        );

        tarjetaAbierta.checklist = checklistNueva;
        pintarChecklist(checklistNueva);
        cargarTarjetas(idProyectoAbierto, esPropioAbierto);
      } catch (error) {
        errorAbrirTarjeta.textContent = error.message;
        errorAbrirTarjeta.classList.remove("d-none");
      }
    });

    const iconoBorrar = document.createElement("i");
    iconoBorrar.className = "bi bi-x";

    botonBorrar.append(iconoBorrar);
    grupo.append(casilla, etiqueta);
    fila.append(grupo, botonBorrar);
    listaChecklist.append(fila);
  }

  const total = checklist.length;
  const hechos = checklist.filter((elemento) => elemento.hecho).length;
  const porcentaje = total > 0 ? (hechos / total) * 100 : 0;

  contadorChecklist.textContent = `${hechos}/${total}`;
  barraChecklist.style.width = `${porcentaje}%`;
  barraChecklist.parentElement.setAttribute("aria-valuenow", porcentaje);
  barraChecklist.parentElement.classList.toggle(
    "completa",
    total > 0 && hechos === total,
  );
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

botonAnadirElemento.addEventListener("click", async () => {
  errorAbrirTarjeta.classList.add("d-none");

  try {
    const checklist = await peticionAPI("/api/checklist.php", "POST", {
      id: tarjetaAbierta.id,
      texto: nuevoElemento.value,
    });

    tarjetaAbierta.checklist = checklist;
    pintarChecklist(checklist);
    nuevoElemento.value = "";
    nuevoElemento.focus();
    cargarTarjetas(idProyectoAbierto, esPropioAbierto);
  } catch (error) {
    errorAbrirTarjeta.textContent = error.message;
    errorAbrirTarjeta.classList.remove("d-none");
  }
});

nuevoElemento.addEventListener("keydown", (evento) => {
  if (evento.key === "Enter") {
    evento.preventDefault();
    botonAnadirElemento.click();
  }
});

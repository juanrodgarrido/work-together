<?php
require_once __DIR__ . '/../app/lib/auth.php';
exigirLogin();
$titulo = "Inicio";
require __DIR__ . '/../app/partials/header.php';
?>
<div class="vh-100 d-flex flex-column">

    <?php require __DIR__ . '/../app/partials/navbar.php'; ?>

    <div class="container-fluid flex-grow-1 overflow-hidden">
        <div class="row h-100">

            <aside class="col-lg-3 col-xl-2 border-end p-lg-3">
                <div class="offcanvas-lg offcanvas-start" id="barraLateral" tabindex="-1"
                    aria-labelledby="barraLateralTitulo">

                    <div class="offcanvas-header border-bottom">
                        <h5 class="offcanvas-title" id="barraLateralTitulo">Proyectos</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                            data-bs-target="#barraLateral" aria-label="Cerrar"></button>
                    </div>

                    <div class="offcanvas-body d-flex flex-column gap-4">
                        <button type="button" class="btn btn-primary w-100 fw-semibold" data-bs-toggle="modal"
                            data-bs-target="#modalNuevoProyecto">
                            <i class="bi bi-plus-lg "></i> Nuevo proyecto
                        </button>

                        <div>
                            <p class="small fw-semibold text-uppercase text-secondary mb-2">Mis proyectos</p>
                            <nav class="nav nav-pills flex-column" id="listaPropios">

                            </nav>
                        </div>

                        <div>
                            <p class="small fw-semibold text-uppercase text-secondary mb-2">Compartidos conmigo</p>
                            <nav class="nav nav-pills flex-column" id="listaCompartidos">

                            </nav>
                        </div>
                    </div>

                </div>
            </aside>

            <main class="col-lg-9 col-xl-10 h-100 overflow-auto p-4">
                <div id="sinProyectos" class="d-none text-center py-5">
                    <p class="text-secondary mb-3">Aún no tienes proyectos</p>
                    <button type="button" class="btn btn-primary fw-semibold" id="botonCrearPrimero"
                        data-bs-toggle="modal" data-bs-target="#modalNuevoProyecto">
                        <i class="bi bi-plus-lg me-1"></i>Crear proyecto
                    </button>
                </div>
                <div id="contenidoProyecto">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h1 class="h3 mb-0" id="nombreProyecto"></h1>
                                <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis"
                                    id="badgeProyecto">Organizador</span>
                            </div>
                            <p class="text-secondary small mb-0" id="descripcionProyecto"></p>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-danger" id="botonBorrarProyecto"
                                aria-label="Borrar proyecto">
                                <i class="bi bi-trash"></i>
                            </button>
                            <button type="button" class="btn btn-outline-secondary" id="botonInvitar"
                                data-bs-toggle="modal" data-bs-target="#modalMiembros">
                                <i class="bi bi-person-plus me-1"></i>Invitar
                            </button>
                            <button type="button" data-bs-toggle="modal" data-bs-target="#modalNuevaTarjeta"
                                id="botonCrearTarjeta" class="btn btn-primary fw-semibold">
                                <i class="bi bi-plus-lg me-1"></i>Nueva tarjeta
                            </button>
                        </div>

                    </div>
                    <div class="row g-3">
                        <div class="col-12 col-md-6 col-xl-3">
                            <section data-columna="ideas"
                                class="bg-body-tertiary border rounded-3 p-3 d-flex flex-column gap-2">
                                <div class="d-flex align-items-center gap-2 small fw-semibold">
                                    <span class="punto punto-ideas rounded-circle"></span>Ideas
                                    <span class="text-secondary contador">0</span>
                                </div>
                                <div class="tarjetas d-flex flex-column gap-2">

                                </div>

                            </section>
                        </div>
                        <div class="col-12 col-md-6 col-xl-3">
                            <section data-columna="por_hacer"
                                class="bg-body-tertiary border rounded-3 p-3 d-flex flex-column gap-2">
                                <div class="d-flex align-items-center gap-2 small fw-semibold">
                                    <span class="punto punto-por_hacer rounded-circle"></span>
                                    Por hacer
                                    <span class="text-secondary contador">0</span>
                                </div>

                                <div class="tarjetas d-flex flex-column gap-2">

                                </div>
                            </section>
                        </div>

                        <div class="col-12 col-md-6 col-xl-3">
                            <section data-columna="en_ello"
                                class="bg-body-tertiary border rounded-3 p-3 d-flex flex-column gap-2">
                                <div class="d-flex align-items-center gap-2 small fw-semibold">
                                    <span class="punto punto-en_ello rounded-circle"></span>
                                    En ello
                                    <span class="text-secondary contador">0</span>
                                </div>

                                <div class="tarjetas d-flex flex-column gap-2">

                                </div>
                            </section>
                        </div>

                        <div class="col-12 col-md-6 col-xl-3">
                            <section data-columna="hecho"
                                class="bg-body-tertiary border rounded-3 p-3 d-flex flex-column gap-2">
                                <div class="d-flex align-items-center gap-2 small fw-semibold">
                                    <span class="punto punto-hecho rounded-circle"></span>
                                    Hecho
                                    <span class="text-secondary contador">0</span>
                                </div>

                                <div class="tarjetas d-flex flex-column gap-2">

                                </div>

                            </section>
                        </div>

                    </div>
                </div>
            </main>

        </div>
    </div>

    <div class="modal fade" id="modalNuevoProyecto" tabindex="-1" aria-labelledby="tituloNuevoProyecto"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" id="formNuevoProyecto">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="tituloNuevoProyecto">Nuevo proyecto</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body d-flex flex-column gap-3">
                    <div class="alert alert-danger d-none mb-0" id="errorNuevoProyecto"></div>
                    <div>
                        <label for="nombreNuevo" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombreNuevo" maxlength="30" required>
                    </div>
                    <div>
                        <label for="descripcionNuevo" class="form-label">Descripción <span
                                class="text-secondary">(opcional)</span></label>
                        <textarea class="form-control" id="descripcionNuevo" rows="3" maxlength="100"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Crear</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="modalNuevaTarjeta" tabindex="-1" aria-labelledby="tituloNuevaTarjeta"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" id="formNuevaTarjeta">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="tituloNuevaTarjeta">Nueva tarjeta</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body d-flex flex-column gap-3">
                    <div class="alert alert-danger d-none mb-0" id="errorNuevaTarjeta"></div>
                    <div>
                        <label for="tituloTarjetaNueva" class="form-label">Título</label>
                        <input type="text" class="form-control" id="tituloTarjetaNueva" maxlength="50" required>
                    </div>
                    <div>
                        <label for="descripcionTarjetaNueva" class="form-label">Descripción <span
                                class="text-secondary">(opcional)</span></label>
                        <textarea class="form-control" id="descripcionTarjetaNueva" rows="3" maxlength="300"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Crear</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="modalAbrirTarjeta" tabindex="-1" aria-labelledby="encabezadoAbrirTarjeta"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" id="formAbrirTarjeta">
                <div class="modal-header">
                    <div class="d-flex align-items-center gap-2">
                        <h2 class="modal-title h5 lh-1" id="encabezadoAbrirTarjeta">Editar tarjeta</h2>
                        <span
                            class="badge rounded-pill border text-secondary fw-normal d-inline-flex align-items-center gap-1">
                            <span id="puntoAbrirTarjeta"></span>
                            <span id="columnaAbrirTarjeta"></span>
                        </span>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <div class="modal-body d-flex flex-column gap-3">
                    <div class="alert alert-danger d-none mb-0" id="errorAbrirTarjeta"></div>

                    <div class="d-flex flex-column gap-3" id="camposAbrirTarjeta">
                        <div>
                            <label for="tituloAbrirTarjeta" class="form-label">Título</label>
                            <input type="text" class="form-control" id="tituloAbrirTarjeta" maxlength="50" required>
                        </div>
                        <div>
                            <label for="descripcionAbrirTarjeta" class="form-label">Descripción <span
                                    class="text-secondary">(opcional)</span></label>
                            <textarea class="form-control" id="descripcionAbrirTarjeta" rows="4"
                                maxlength="300"></textarea>
                        </div>
                    </div>

                    <div class="d-none" id="lecturaAbrirTarjeta">
                        <p class="small text-secondary mb-1">Descripción</p>
                        <p class="mb-0" id="descripcionLecturaTarjeta" style="white-space: pre-line;"></p>
                    </div>

                    <div class="d-flex flex-column gap-2" id="bloqueChecklist">
                        <div class="d-flex justify-content-between">
                            <span class="small text-secondary">Checklist</span>
                            <span class="small text-secondary" id="contadorChecklist">0/0</span>
                        </div>

                        <div class="progress" style="height: 4px;" role="progressbar"
                            aria-label="Progreso de la checklist" aria-valuenow="0" aria-valuemin="0"
                            aria-valuemax="100">
                            <div class="progress-bar" id="barraChecklist" style="width: 0%;"></div>
                        </div>

                        <div class="d-flex flex-column gap-1" id="listaChecklist"></div>

                        <div class="input-group" id="filaNuevoElemento">
                            <input type="text" class="form-control" id="nuevoElemento" placeholder="Nuevo elemento"
                                maxlength="100" aria-label="Nuevo elemento">
                            <button type="button" class="btn btn-outline-secondary"
                                id="botonAnadirElemento">Añadir</button>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger me-auto" id="botonBorrarTarjeta">
                        <i class="bi bi-trash me-1"></i>Borrar
                    </button>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"
                        id="botonCerrarTarjeta">Cancelar</button>
                    <button type="submit" class="btn btn-primary fw-semibold" id="botonGuardarTarjeta">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="modalMiembros" tabindex="-1" aria-labelledby="tituloMiembros" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="tituloMiembros">Miembros</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body d-flex flex-column gap-3">
                    <div class="alert alert-danger d-none mb-0" id="errorInvitar"></div>

                    <form id="formInvitar">
                        <div class="input-group">
                            <input type="email" class="form-control" id="emailInvitar" placeholder="Email del usuario"
                                maxlength="100" required aria-label="Email del usuario">
                            <button type="submit" class="btn btn-primary fw-semibold">Invitar</button>
                        </div>
                    </form>

                    <div class="d-flex flex-column gap-2" id="listaMiembros">
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.7/Sortable.min.js"></script>
<script type="module" src="/js/proyectos.js"></script>

<?php
require __DIR__ . '/../app/partials/footer.php';


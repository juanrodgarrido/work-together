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
                        <button type="button" class="btn btn-primary w-100 fw-semibold">
                            <i class="bi bi-plus-lg "></i> Nuevo proyecto
                        </button>

                        <div>
                            <p class="small fw-semibold text-uppercase text-secondary mb-2">Mis proyectos</p>
                            <nav class="nav nav-pills flex-column">
                                <a href="#" class="nav-link active" aria-current="page">Proyecto DAW</a>
                                <a href="#" class="nav-link">Web personal</a>
                                <a href="#" class="nav-link">Mudanza</a>
                            </nav>
                        </div>

                        <div>
                            <p class="small fw-semibold text-uppercase text-secondary mb-2">Compartidos conmigo</p>
                            <nav class="nav nav-pills flex-column">
                                <a href="#" class="nav-link"><i class="bi bi-people me-2"></i>Trabajo de grupo</a>
                            </nav>
                        </div>
                    </div>

                </div>
            </aside>

            <main class="col-lg-9 col-xl-10 h-100 overflow-auto p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <h1 class="h3 mb-0">Nombre del proyecto</h1>
                            <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis">Organizador</span>
                        </div>
                        <p class="text-secondary small mb-0">Descripción del proyecto</p>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary">
                            <i class="bi bi-person-plus me-1"></i>Invitar
                        </button>
                        <button type="button" class="btn btn-primary fw-semibold">
                            <i class="bi bi-plus-lg me-1"></i>Nueva tarjeta
                        </button>
                    </div>

                </div>
                <div class="row g-3">
                    <div class="col-12 col-md-6 col-xl-3">
                        <section class="bg-body-tertiary border rounded-3 p-3 d-flex flex-column gap-2">
                            <div class="d-flex align-items-center gap-2 small fw-semibold">
                                <span class="punto punto-ideas rounded-circle"></span>Ideas
                                <span class="text-secondary">2</span>
                            </div>
                            <article class="card">
                                <div class="card-body">
                                    <p class="small fw-medium mb-0">Modo oscuro opcional</p>
                                </div>
                            </article>
                            <article class="card">
                                <div class="card-body">
                                    <p class="small fw-medium mb-0">Exportar a PDF</p>
                                </div>
                            </article>

                        </section>
                    </div>
                    <div class="col-12 col-md-6 col-xl-3">
                        <section class="bg-body-tertiary border rounded-3 p-3 d-flex flex-column gap-2">
                            <div class="d-flex align-items-center gap-2 small fw-semibold">
                                <span class="punto punto-por-hacer rounded-circle"></span>
                                Por hacer
                                <span class="text-secondary">2</span>
                            </div>
                            <article class="card">
                                <div class="card-body">
                                    <p class="small fw-medium mb-0">Página de proyectos</p>
                                </div>
                            </article>
                            <article class="card">
                                <div class="card-body">
                                    <p class="small fw-medium mb-0">Invitar miembros por email</p>
                                </div>
                            </article>
                        </section>
                    </div>

                    <div class="col-12 col-md-6 col-xl-3">
                        <section class="bg-body-tertiary border rounded-3 p-3 d-flex flex-column gap-2">
                            <div class="d-flex align-items-center gap-2 small fw-semibold">
                                <span class="punto punto-en-ello rounded-circle"></span>
                                En ello
                                <span class="text-secondary">1</span>
                            </div>
                            <article class="card">
                                <div class="card-body">
                                    <p class="small fw-medium mb-0">Registro y login</p>
                                </div>
                            </article>
                        </section>
                    </div>

                    <div class="col-12 col-md-6 col-xl-3">
                        <section class="bg-body-tertiary border rounded-3 p-3 d-flex flex-column gap-2">
                            <div class="d-flex align-items-center gap-2 small fw-semibold">
                                <span class="punto punto-hecho rounded-circle"></span>
                                Hecho
                                <span class="text-secondary">2</span>
                            </div>
                            <article class="card">
                                <div class="card-body">
                                    <p class="small fw-medium mb-0">Entorno Docker</p>
                                </div>
                            </article>
                            <article class="card">
                                <div class="card-body">
                                    <p class="small fw-medium mb-0">Base del backend</p>
                                </div>
                            </article>
                        </section>
                    </div>

                </div>
            </main>

        </div>
    </div>

</div>

<?php
require __DIR__ . '/../app/partials/footer.php';


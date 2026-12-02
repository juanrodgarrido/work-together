<nav class="navbar border-bottom">
    <div class="container-fluid">

        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-link text-body p-0 d-lg-none"
                data-bs-toggle="offcanvas" data-bs-target="#barraLateral"
                aria-controls="barraLateral" aria-label="Abrir proyectos">
                <i class="bi bi-list fs-4"></i>
            </button>

            <a href="/" class="navbar-brand d-flex align-items-center gap-2 fw-bold font-titulo">
                <img src="/img/icono.svg" width="28" height="28" alt="">
                Work Together
            </a>
        </div>

        <div class="d-flex align-items-center gap-3">
            <span class="fw-medium d-none d-sm-inline">
                <?= htmlspecialchars(usuarioActual()['nombre']) ?>
            </span>
            <form method="post" action="/actions/logout.php">
                <button type="submit" class="btn btn-outline-secondary btn-sm">Cerrar sesión</button>
            </form>
        </div>

    </div>
</nav>
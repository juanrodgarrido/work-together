# Work Together

Aplicación web tipo Trello para organizar proyectos en un tablero Kanban. Cada usuario crea sus proyectos, cada proyecto tiene cuatro columnas (Ideas, Por hacer, En ello y Hecho) y las tarjetas pueden llevar una checklist. Los proyectos se pueden compartir con otros usuarios registrados.

Solo se puede usar con sesión iniciada: sin sesión únicamente se ven el login y el registro.

## Tecnologías

- **Cliente:** HTML, Bootstrap 5.3, Bootstrap Icons, JavaScript con módulos y `fetch`, SortableJS para arrastrar tarjetas.
- **Servidor:** PHP 8.4 con Apache. Las páginas comprueban la sesión y la API responde en JSON.
- **Base de datos:** MongoDB Atlas, con la extensión `mongodb` y la librería `mongodb/mongodb` (Composer).
- **Entorno:** Docker Compose con un solo servicio (`web`).

## Puesta en marcha

1. Copiar `.env.example` a `.env` y poner la cadena de conexión de Atlas (`MONGODB_URI`) y el nombre de la base de datos (`MONGODB_DB`).
2. Levantar el contenedor:
   ```bash
   docker compose up -d --build
   ```
3. Instalar las dependencias de PHP desde el contenedor (la carpeta del proyecto se monta como volumen, así que `vendor/` tiene que estar en ella):
   ```bash
   docker compose exec web composer install
   ```
4. Crear el índice único del email de los usuarios (solo la primera vez):
   ```bash
   docker compose exec web php app/scripts/indice_email.php
   ```
5. Abrir http://localhost:8080 y registrarse.

Los errores de PHP no se muestran en el navegador (se usa `php.ini-production`); se ven con `docker compose logs web`.

## Estructura

```
proyecto-work-together/
├── app/                  # código interno, fuera del DocumentRoot
│   ├── lib/              # auth.php, conexion.php, permisos.php, respuesta.php
│   ├── partials/         # header.php, navbar.php, footer.php
│   └── scripts/          # indice_email.php
├── src/                  # DocumentRoot: lo único accesible por URL
│   ├── index.php, login.php, registro.php
│   ├── actions/logout.php
│   ├── api/              # proyectos, tarjetas, mover, checklist, miembros, abandonar
│   ├── js/               # api.js, proyectos.js, tarjetas.js, miembros.js
│   ├── css/style.css
│   └── img/icono.svg
├── docs/diagramas/       # imágenes de este README
├── Dockerfile
└── docker-compose.yml
```

`app/`, `vendor/` y `.env` quedan fuera de `src/`, así que no se pueden pedir desde el navegador.

## Principales funciones

### Qué puede hacer cada usuario

Quien crea un proyecto es su **organizador**; los usuarios invitados son **miembros**. Los permisos se comprueban siempre en el servidor: ocultar un botón es solo interfaz.

| Funcionalidad | Organizador | Miembro |
| --- | --- | --- |
| Registrarse, iniciar y cerrar sesión | Sí | Sí |
| Crear y borrar proyectos (al borrar se borran sus tarjetas) | Sí | No |
| Ver el tablero con las tarjetas desplegadas | Sí | Sí |
| Crear, editar y borrar tarjetas (modal) | Sí | No |
| Mover y reordenar tarjetas arrastrando | Sí | No |
| Añadir y borrar elementos de la checklist | Sí | No |
| Marcar y desmarcar elementos de la checklist desde el tablero | Sí | Sí |
| Invitar por email a usuarios registrados y quitar miembros | Sí | No |
| Abandonar un proyecto compartido | No | Sí |

### API

Hay un archivo por recurso y cada uno distingue la acción por el método HTTP. Los datos se envían en JSON y las respuestas también: si va bien, los datos; si falla, `{"error": "mensaje"}` con el código adecuado (400 datos no válidos, 401 sin sesión, 404 no existe o no tienes permiso, 405 método no permitido).

| Endpoint | Métodos | Quién puede |
| --- | --- | --- |
| `api/proyectos.php` | GET, POST, DELETE | El propio usuario (borrar, solo el organizador) |
| `api/tarjetas.php` | GET · POST, PATCH, DELETE | GET organizador o miembro · el resto solo el organizador |
| `api/mover.php` | PATCH | Solo el organizador |
| `api/checklist.php` | POST, DELETE · PATCH | Añadir y borrar solo el organizador · marcar organizador o miembro |
| `api/miembros.php` | GET · POST, DELETE | GET organizador o miembro · invitar y quitar solo el organizador |
| `api/abandonar.php` | DELETE | Solo un miembro, y solo a sí mismo: el usuario sale de la sesión, no de la petición |

### Funciones más importantes

**Servidor (`app/lib/`)**, usadas por todos los endpoints:

- `exigirLogin()` y `exigirLoginAPI()`: sin sesión, la primera redirige al login y la segunda responde 401 en JSON. La API no puede redirigir porque `fetch` seguiría la redirección y recibiría la página de login con un 200.
- `esOrganizador()` y `tieneAcceso()`: devuelven `true` o `false` según si el usuario es el organizador del proyecto, o organizador o miembro. No responden ellas: el endpoint decide qué error dar.
- `responderJSON()` y `responderError()`: ponen la cabecera, el código HTTP, convierten a JSON y terminan. Así todas las respuestas salen iguales.
- `obtenerBD()`: conecta con Atlas usando las variables del `.env`.

**Cliente (`src/js/`)**, un módulo por recurso:

- `peticionAPI(url, metodo, datos)`: todas las peticiones pasan por aquí. Envía el JSON, manda al login si llega un 401 y lanza un error con el mensaje del servidor si la respuesta no es correcta.
- `cargarProyectos()` y `abrirProyecto()`: pintan la barra lateral (mis proyectos y compartidos) y, al abrir uno, rellenan la cabecera, ocultan los botones según el rol y cargan sus tarjetas y miembros.
- `cargarTarjetas()` y `crearTarjeta()`: piden las tarjetas, las pintan en su columna con la descripción, la checklist y la barra de progreso, y activan el arrastre solo si eres el organizador.
- `cargarMiembros()`: pinta la lista del modal de miembros, con el organizador primero.

### Recorrido de una acción: marcar un elemento de la checklist

1. El usuario marca una casilla en una tarjeta del tablero.
2. Salta el evento `change` y el JS llama a `peticionAPI("/api/checklist.php", "PATCH", {id, elemento, hecho})`.
3. Sale la petición con el JSON en el cuerpo y la cookie de sesión.
4. El PHP comprueba la sesión, valida los datos, busca la tarjeta y comprueba con `tieneAcceso()` que el usuario es organizador o miembro de su proyecto.
5. Actualiza solo ese elemento en Mongo (`checklist.$.hecho`) y responde 200 con la checklist.
6. El JS vuelve a pintar el tablero. Si algo falla, deshace la marca y avisa.

### Datos en MongoDB

| Colección | Campos |
| --- | --- |
| `usuarios` | `_id`, `nombre`, `email` (único, en minúsculas), `password` (hash), `creado` |
| `proyectos` | `_id`, `nombre`, `descripcion`, `organizador_id`, `miembros` (array de ids), `creado` |
| `tarjetas` | `_id`, `proyecto_id`, `titulo`, `descripcion`, `columna`, `orden`, `checklist` (array de `{id, texto, hecho}`), `creado` |

La checklist va dentro de la tarjeta porque siempre se usa con ella; las tarjetas van en su propia colección para poder actualizarlas una a una.

## Diagramas de clases

El proyecto no tiene clases, así que cada archivo se dibuja como una clase UML: en el primer bloque sus variables y en el segundo sus funciones. Las flechas discontinuas son dependencias (`import` en JS, `require_once` en PHP).

### Cliente: módulos JavaScript

`+` es una función exportada y `-` una privada del módulo. `«evento»` son los listeners que registra el módulo al cargarse.

![Diagrama UML de los módulos JavaScript](docs/diagramas/cliente-js.png)

### Servidor: API y librería

En los endpoints, cada operación es un método HTTP: `(?x)` va en la URL y `({x})` en el cuerpo JSON.

![Diagrama UML de la API y la librería PHP](docs/diagramas/api-php.png)

### Servidor: páginas, partials y scripts

![Diagrama UML de las páginas, partials y scripts PHP](docs/diagramas/paginas-php.png)

## Principales problemas y soluciones

**1. La API no puede redirigir al login.**
Si la API usara la misma comprobación que las páginas, que redirige al login, `fetch` seguiría la redirección sin avisar: el JS recibiría la página de login con un 200 y fallaría al leerla como JSON. Por eso la API usa `exigirLoginAPI()`, que responde 401 en JSON, y `peticionAPI()` manda al login cuando recibe un 401.

**2. Los ids de Mongo.**
Los ids de Mongo son objetos: sin convertirlos salen en el JSON como `{"$oid": "..."}`, y un id guardado como texto no coincide en las búsquedas con un `ObjectId`. Las referencias se guardan siempre como `ObjectId`, se pasan a texto con `(string)` al responder y, para comparar dos ids en PHP, se convierten los dos a texto (con `===`, dos objetos solo son iguales si son el mismo objeto).

**3. Ids vacíos o inventados.**
`new ObjectId()` con un texto mal formado lanza una excepción, y con `null` crea un id nuevo. Por eso los ids se leen con `?? ""` y se convierten dentro de un `try/catch` que responde 400.

**4. Huecos en el orden de las tarjetas.**
Al borrar o mover una tarjeta, el campo `orden` de las demás se quedaba igual y aparecían huecos o números repetidos. Lo resolví con `updateMany` y `$inc`: se cierra el hueco en la columna de origen, se abre en la de destino y después se guarda la tarjeta en su sitio.

**5. Arrastrar tarjetas.**
El drag and drop nativo del navegador muestra una copia semitransparente y casi no funciona en móvil. Usé SortableJS con `forceFallback`; en pantallas táctiles hay que mantener pulsado un momento (`delay`) para que se pueda hacer scroll sobre las tarjetas.

**6. Datos viejos después de mover.**
Al mover una tarjeta, los contadores tardaban en actualizarse y el modal seguía mostrando la columna anterior, porque cada tarjeta guardaba sus datos de antes. Ahora los contadores se actualizan al soltar y el tablero se vuelve a cargar siempre después de la petición.

**7. Elementos de la checklist identificados por su posición.**
Si dos usuarios tocan la misma checklist, la posición de un elemento puede cambiar mientras el otro la tiene abierta. Cada elemento tiene su propio `id` y se marca con el operador posicional de Mongo (`checklist.$.hecho`).

**8. Marcar una casilla abría el modal.**
Con la checklist en el tablero, el clic en una casilla subía hasta la tarjeta (propagación de eventos) y abría el modal, y además se podía empezar a arrastrar. Lo solucioné con `stopPropagation()` en cada fila y con la opción `filter` de SortableJS.

**9. Importación circular entre módulos.**
`tarjetas.js` y `miembros.js` necesitaban saber qué proyecto estaba abierto, que se guardaba en `proyectos.js`, y ese archivo ya los importaba a ellos. Cada módulo guarda su propia variable `idProyectoAbierto`, que recibe al abrir el proyecto.

**10. Respuestas vacías.**
Un endpoint que respondía 200 sin cuerpo daba "Unexpected end of JSON input" en el cliente. Desde entonces todas las respuestas llevan JSON, también los DELETE.

**11. Colores de Bootstrap.**
Cambiar el color principal en `:root` no cambiaba los botones, la barra de progreso ni las casillas, porque Bootstrap trae esos colores ya puestos en cada componente. Hay que cambiar las variables de cada componente (`--bs-btn-color`, `--bs-progress-bar-bg`...) en `style.css`.

**12. XSS.**
Los títulos, descripciones y nombres los escriben los usuarios. Todo se pinta con `createElement` y `textContent`, nunca con `innerHTML`, así que un `<b>` escrito en una tarjeta se ve como texto.

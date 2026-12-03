export async function peticionAPI(url, metodo = "GET", datos = null) {
  const opciones = { method: metodo };

  if (datos) {
    opciones.headers = { "Content-Type": "application/json" };
    opciones.body = JSON.stringify(datos);
  }

  const respuesta = await fetch(url, opciones);

  if (respuesta.status === 401) {
    location.href = "/login.php";
      return;
  }


  const json = await respuesta.json();

  if (!respuesta.ok) {
        throw new Error(json.error);
    }

    
    return json;
}

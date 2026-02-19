
console.log("main.js cargado ✅");

// --- API interna (favoritos) ---
async function obtenerFavoritosUsuario() {
  try {
    const res = await fetch("api/favoritos_list.php");
    const data = await res.json();
    return new Set(data.ids || []);
  } catch (e) {
    return new Set();
  }
}

async function toggleFavorito(cripto) {
  const formData = new FormData();
  formData.append("api_id", cripto.id);
  formData.append("nombre", cripto.name);
  formData.append("simbolo", cripto.symbol);

  const res = await fetch("api/favorito_toggle.php", {
    method: "POST",
    body: formData,
  });

  if (res.status === 401) {
    alert("Debes iniciar sesión para usar favoritos.");
    return null;
  }

  const data = await res.json();
  if (!data.ok) {
    alert(data.error || "No se pudo actualizar favorito");
    return null;
  }
  return data.action; // "added" o "removed"
}

// --- Helpers UI ---
function formatearPrecioEUR(num) {
  return (num ?? 0).toLocaleString("es-ES", { style: "currency", currency: "EUR" });
}

function renderFilaCripto(c, i, esFav) {
  const cambio = c.price_change_percentage_24h ?? 0;
  const clase = cambio >= 0 ? "pos" : "neg";
  const precio = formatearPrecioEUR(c.current_price);
  const textoFav = esFav ? "FAV ✓" : "FAV";

  return `
    <div class="fila-cripto">
      <div class="col-izq">
        <div class="rank">${i + 1}</div>
        <img class="logo-cripto" src="${c.image}" alt="${c.name}">
      </div>

      <div class="col-centro">
        <div class="nombre-cripto">
          ${c.name} <span class="simbolo-inline">(${String(c.symbol).toUpperCase()})</span>
        </div>
      </div>

      <div class="col-der">
        <button class="btnFav ${esFav ? "isFav" : ""}"
                data-id="${c.id}"
                data-name="${c.name}"
                data-symbol="${c.symbol}">
          ${textoFav}
        </button>
        <div class="precio-cripto">${precio}</div>
        <div class="cambio-cripto ${clase}">${cambio.toFixed(2)}%</div>
      </div>
    </div>
  `;
}

document.addEventListener("DOMContentLoaded", () => {
  // Elementos (solo existen en lista_criptos.php)
  const tabTodas = document.getElementById("tabTodas");
  const tabFavoritos = document.getElementById("tabFavoritos");
  const listaTop = document.getElementById("listaTop");
  const listaFavoritos = document.getElementById("listaFavoritos");
  const selectOrden = document.getElementById("ordenSelect");
  const btnActualizar = document.getElementById("btnActualizar");

  // Si no estamos en la página de criptos, salimos
  if (!listaTop || !listaFavoritos || !tabTodas || !tabFavoritos || !selectOrden || !btnActualizar) return;

  // Estado
  let listaCriptosActual = [];
  let favoritosSet = new Set();
  let modo = "todas"; // "todas" | "favoritos"

  // Tabs
  function activarTab(nuevoModo) {
    modo = nuevoModo;

    const esTodas = modo === "todas";
    tabTodas.classList.toggle("tab--activa", esTodas);
    tabFavoritos.classList.toggle("tab--activa", !esTodas);

    listaTop.style.display = esTodas ? "grid" : "none";
    listaFavoritos.style.display = esTodas ? "none" : "grid";

    if (!esTodas) pintarFavoritos();
  }

  tabTodas.addEventListener("click", () => activarTab("todas"));
  tabFavoritos.addEventListener("click", () => activarTab("favoritos"));

  // Pintar listas
  function pintarTop() {
    listaTop.innerHTML = listaCriptosActual
      .map((c, i) => renderFilaCripto(c, i, favoritosSet.has(c.id)))
      .join("");
  }

  function pintarFavoritos() {
    const favoritas = listaCriptosActual.filter((c) => favoritosSet.has(c.id));

    if (favoritas.length === 0) {
      listaFavoritos.innerHTML = `<p class="muted">No tienes favoritos todavía.</p>`;
      return;
    }

    listaFavoritos.innerHTML = favoritas
      .map((c, i) => renderFilaCripto(c, i, true))
      .join("");
  }

  // Cargar Top10 desde CoinGecko (luego lo cambiamos a proxy si quieres)
  async function cargarTop10() {
    listaTop.innerHTML = `<p class="muted">Cargando Top 10…</p>`;

    favoritosSet = await obtenerFavoritosUsuario();

    const ordenElegido = selectOrden.value;
    let orderApi = "market_cap_desc";
    if (ordenElegido === "volume_desc") orderApi = "volume_desc";

    const url =
      "https://api.coingecko.com/api/v3/coins/markets" +
      "?vs_currency=eur" +
      "&order=" + encodeURIComponent(orderApi) +
      "&per_page=10&page=1" +
      "&price_change_percentage=24h";

    try {
      const resp = await fetch(url);
      if (!resp.ok) throw new Error("La API respondió con error");
      let data = await resp.json();

      // Orden por cambio en JS
      if (ordenElegido === "change_desc") {
        data.sort((a, b) => (b.price_change_percentage_24h ?? 0) - (a.price_change_percentage_24h ?? 0));
      } else if (ordenElegido === "change_asc") {
        data.sort((a, b) => (a.price_change_percentage_24h ?? 0) - (b.price_change_percentage_24h ?? 0));
      }

      listaCriptosActual = data;

      pintarTop();
      if (modo === "favoritos") pintarFavoritos();
    } catch (e) {
      listaTop.innerHTML = `<p class="muted">Error cargando datos. Pulsa "Actualizar".</p>`;
      console.error(e);
    }
  }

  btnActualizar.addEventListener("click", cargarTop10);
  selectOrden.addEventListener("change", cargarTop10);

  // Delegación de eventos: un solo listener para cada lista
  async function onClickFav(e) {
    const btn = e.target.closest(".btnFav");
    if (!btn) return;

    const id = btn.dataset.id;
    const name = btn.dataset.name || id;
    const symbol = btn.dataset.symbol || "";

    const action = await toggleFavorito({ id, name, symbol });
    if (!action) return;

    if (action === "added") favoritosSet.add(id);
    if (action === "removed") favoritosSet.delete(id);

    // Repintamos lo mínimo necesario
    pintarTop();
    if (modo === "favoritos") pintarFavoritos();
  }

  listaTop.addEventListener("click", onClickFav);
  listaFavoritos.addEventListener("click", onClickFav);

  // Inicio
  activarTab("todas");
  cargarTop10();
});
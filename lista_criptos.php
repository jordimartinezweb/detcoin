<?php
include 'partials/header.php';
?>

<section class="card">
    <div class="cabecera-seccion">
        <h1>Criptomonedas</h1>

        <div class="barra-filtros">
            <div class="tabs">
                <button class="tab tab--activa" id="tabTodas" type="button">Todas</button>
                <button class="tab" id="tabFavoritos" type="button">Favoritos</button>
            </div>

            
        <!--Dejamos preparado el selector para ordenación (lo activamos después) -->
            <label for="ordenSelect" class="solo-desktop">Ordenar por:</label>
            <select id="ordenSelect">
                <option value="market_cap_desc">Capitalización</option>
                <option value="volume_desc">Volumen 24h</option>
                <option value="change_desc">Subidas 24h</option>
                <option value="change_asc">Bajadas 24h</option>
            </select>

            <button class="btn btn--secundario" id="btnActualizar" type="button">Actualizar</button>
        </div>
    </div>

    <!-- Contenedor donde pintaremos el Top 10 -->
    <div id="listaTop" class="lista-top">
        <p class="muted">Aquí se mostrará el Top 10 desde la API.</p>
    </div>

    <!-- Contenedor donde pintaremos Favoritos -->
    <div id="listaFavoritos" class="lista-top" style="display:none;">
        <p class="muted">Aquí se mostrarán tus criptos favoritos </p>
    </div>
</section>

<?php
include 'partials/footer.php';
?>

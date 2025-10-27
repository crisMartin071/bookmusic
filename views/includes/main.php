<main>
    <section>
        <h3>Temas destacados:</h3>
        <article>
            <?php
                $contenido = file_get_contents("views/dataFiles/canciones.json");
                $canciones = json_decode($contenido, true);
                generar_cartas($canciones)
            ?>
        </article>
    </section>
    <section>
        <h3>Albums destacados:</h3>
        <article>
            <?php
                $contenido = file_get_contents("views/dataFiles/album.json");
                $albums = json_decode($contenido, true);
                generar_cartas($albums)
            ?>
        </article>
    </section>
    <section>
        <h3>Podcasts:</h3>
        <article>
            <?php
                $contenido = file_get_contents("views/dataFiles/podcast.json");
                $podcast = json_decode($contenido, true);
                generar_cartas($podcast);
            ?>
        </article>
    </section>
</main>
<?php 
function generar_cartas(array $coleccion){
    if(count($coleccion) <= 5){
        foreach($coleccion as $elemento):?>
            <div class="tarjeta">
                <img src="views/images/<?php echo $elemento["imagen"]; ?>">
                <div>
                    <h1><?php echo $elemento["nombre"]; ?></h1>
                    <p>Artista: <?php echo $elemento["artista"]; ?></p>
                </div>
            </div> 
        <?php endforeach;
    }else{
        for($contador = 0; $contador < 5; $contador++):?>
            <div class="tarjeta">
                <img src="views/images/<?php echo $coleccion["contador"]["imagen"]; ?>">
                <div>
                    <h1><?php echo $coleccion["contador"]["nombre"]; ?></h1>
                    <p>Artista: <?php echo $coleccion["contador"]["artista"]; ?></p>
                </div>
            </div> 
        <?php endfor;
    }
}
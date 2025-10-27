<main id="mostrador">
    <h1>Tarifas</h1>
    <div>
        <div>
        <?php
            $direccion = file_get_contents("views/dataFiles/tarifas.json");
            $contenido = json_decode($direccion, true);
        ?>
            <form method="get">
                <select name="posicion" onchange="this.form.submit()">
                    <option value="">Selecciona una opción</option>
                    <?php 
                        $tarifasTotales = count($contenido);

                        for($contador = 0; $contador < $tarifasTotales; $contador++):?>
                            <option value="<?php echo $contador ?>"> Tarifa: <?php echo ($contador+1)?></option>
                        <?php endfor;
                    ?>

                </select>
            </form>
        </div>
        <?php
            if (isset($_GET["posicion"])):
        ?>
        <div id="informacion">
                <?php
                    $numTarifa = $_GET["posicion"];
                ?>
                <div>
                    <?php generadorPasadorTarifas($contenido, $numTarifa); ?>
                </div>
                <?php
                    $tarifa = $contenido[$numTarifa]; ?>
                    <?php
                        if(isset($tarifa["imagen"])){
                            ?>
                            <img src="views/images/imagenesID/<?php echo $tarifa["imagen"]?>">
                            <?php
                        }
                    ?>
                    <h4>Codigo: <?php echo $tarifa["codigo"] ?></h4>
                    <h4>Fecha alta: <?php echo $tarifa["fechaAlta"] ?></h4>
                    <h4>Fecha baja: <?php echo $tarifa["fechaBaja"] ?></h4>
                    <h4>Tarifa base: <?php echo $tarifa["tarifaBase"] ?>€</h4>
                    <h4>Usuario: <?php echo $tarifa["usuario"] ?></h4>
                    <h4>Email: <?php echo $tarifa["email"] ?></h4>
                    <h4>Maxima rebaja: <?php echo $tarifa["maxRebaja"] ?>%</h4>
                    <?php
            
            ?>
        </div>
        <div id="planes">
            <?php 
                mostrarTarifas($tarifa);
            ?>
        </div>
        <?php
            endif;
        ?>
    </div>
    <?php
        function generadorPasadorTarifas(array $contenido, int $numTarifa): void{
            if(count($contenido) != 1){
                if($numTarifa == 0):
                ?>
                    <a href="/tarifas?posicion=<?php echo ($_GET["posicion"] + 1)?>">Siguiente</a>
                <?php
                elseif($numTarifa == count($contenido) - 1):
                ?>
                    <a href="/tarifas?posicion=<?php echo ($_GET["posicion"] - 1)?>">Antes</a>
                <?php
                else:
                ?>
                    <a href="/tarifas?posicion=<?php echo ($_GET["posicion"] - 1)?>">Antes</a>
                    <a href="/tarifas?posicion=<?php echo ($_GET["posicion"] + 1)?>">Siguiente</a>
                <?php
                endif;
            }
        }

        function mostrarTarifas(array $tarifa): void{
            $tarifas = $tarifa["tarifas"];
            ?><table>
                <tr>
                    <th>Nº meses</th>
                    <th>Precio mensual</th>
                    <th>Precio anual</th>
                </tr>

                <?php foreach ($tarifas as $tarifaGenerada): ?>
                    <tr>
                        <td><?php echo $tarifaGenerada["numeroDelMes"] ?></li>
                        <td><?php echo $tarifaGenerada["precioMensual"] ?>€</li>
                        <td><?php echo $tarifaGenerada["precioAnual"] ?>€</li>
                    </tr>
                <?php endforeach;
                ?>
            </table><?php
        }
    ?>
</main>
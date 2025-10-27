<main id="generador">
    <?php
        define("PRECIO_BASE", 50);
        define("LIMITE_MESES", 24);
    ?>
    <h2>Generador de tarifas</h2>
    <form action="" method="post">
        <label for="cantidadDeseada">Introduzca la cantidad de dinero 
            que desea pagar por suscripción en €:</label>
        <input type="number" name="cantidadDeseada">
        <input type="submit" value="Calcular">
    </form>
    <?php
        if(isset($_POST["cantidadDeseada"])){
            if($_POST["cantidadDeseada"] < PRECIO_BASE - (PRECIO_BASE * 0.30)){
                echo "<h1>La cantidad no puede ser inferior a 35€</h1>";

            }else if($_POST["cantidadDeseada"] > PRECIO_BASE){
                echo "<h1>La cantidad no puede ser mayor que el precio base (50€)</h1>";

            }else{
                crearTarifas();
            }
        }

        function crearTarifas(): void{
            $cantidadIndicada = $_POST["cantidadDeseada"];
                $tarifas = [];

                for($mes = 1; $mes <= LIMITE_MESES; $mes++){
                    $porcentaje = ($mes * 0.30)/24;
                    $precioMes =  round(PRECIO_BASE - (PRECIO_BASE * $porcentaje), 2);

                    if($precioMes <= $cantidadIndicada){
                        $precioAnual = 12 * $precioMes;
                        $tarifa = ["numeroDelMes"=> $mes ,"precioMensual" => $precioMes, "precioAnual" => $precioAnual];
                        array_push($tarifas, $tarifa);
                    }
                }

                ?><table>
                    <tr>
                        <th>Nº de meses</th>
                        <th>Precio mensual</th>
                        <th>Precio anual</th>
                    </tr>
                
                <?php foreach($tarifas as $tarifa): ?>
                    <tr>
                        <td><?php echo $tarifa["numeroDelMes"] ?></li>
                        <td><?php echo $tarifa["precioMensual"] ?>€</li>
                        <td><?php echo $tarifa["precioAnual"] ?>€</li>
                    </tr>
                <?php endforeach; 
                ?></table><?php
        }
    ?>
</main>
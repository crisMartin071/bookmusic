<main id="formulario">
    <h1>Añade una nueva tarifa</h1>
    <form action="" method="post" enctype="multipart/form-data">
        <label for="codigo">Código:</label>
        <input type="text" name="codigo">
        <div>
            <div>
                <label for="fechaAlta">Fecha alta:</label>
                <input type="date" name="fechaAlta">
            </div>
            <div>
                <label for="fechaBaja">Fecha baja:</label>
                <input type="date" name="fechaBaja">
            </div>
        </div>
        <label for="usuario">Nombre:</label>
        <input type="text" name="usuario">
        <label for="email">Email:</label>
        <input type="email" name="email">
        <label for="imagen">Imagen:</label>
        <input type="file" name="imagen">
        <label for="tarifaBase">Tarifa base:</label>
        <input type="number" name="tarifaBase">
        <label for="maxRebaja">Maxima rebaja:</label>
        <input type="number" name="maxRebaja">
        <input type="submit" value="Añadir">
    </form>
    <?php
        if(isset($_POST["codigo"])){
            if(verificarDatos()){
                $json = file_get_contents("views/dataFiles/tarifas.json");
                $contenido = json_decode($json);

                $nombreImagen = "";
                $tarifa = [];
                
                if($_FILES["imagen"]["error"] === 0 && $_FILES["imagen"]["name"] !== ""){
                    $nombreImagen = uniqid() . "." . pathinfo($_FILES["imagen"]["name"], PATHINFO_EXTENSION);
                    moverImagenes($nombreImagen);

                    $tarifa = ["codigo" => $_POST["codigo"], 
                            "fechaAlta" => $_POST["fechaAlta"],
                            "fechaBaja" => $_POST["fechaBaja"],
                            "usuario" => strtolower($_POST["usuario"]),
                            "email" => $_POST["email"], 
                            "imagen" => $nombreImagen,
                            "tarifaBase" => $_POST["tarifaBase"], 
                            "maxRebaja" => $_POST["maxRebaja"],
                            "tarifas" => crearTarifas($_POST["tarifaBase"], $_POST["maxRebaja"])];
                }else{
                    $tarifa = ["codigo" => $_POST["codigo"], 
                            "fechaAlta" => $_POST["fechaAlta"],
                            "fechaBaja" => $_POST["fechaBaja"],
                            "usuario" => strtolower($_POST["usuario"]),
                            "email" => $_POST["email"],
                            "tarifaBase" => $_POST["tarifaBase"], 
                            "maxRebaja" => $_POST["maxRebaja"],
                            "tarifas" => crearTarifas($_POST["tarifaBase"], $_POST["maxRebaja"])];
                }

                array_push($contenido, $tarifa);
                file_put_contents("views/dataFiles/tarifas.json", json_encode($contenido, JSON_PRETTY_PRINT));
                
                ?>
                <div id="cajaResultado">
                    <h1>La tarifa ha sido ingresada con exito</h1>
                </div>
                <?php
            }
        }

        function verificarDatos(): bool{
            $tarifaLista = true;
            $errores = [];

            if(!preg_match("/^cod-[0-9]{4,5}$/", $_POST["codigo"])){
                $tarifaLista = false;
                array_push($errores, "El formato del codigo es: cod-['Numeros hasta 4-5 cifras']");
            }

            if(!($_POST["fechaAlta"] < $_POST["fechaBaja"])){
                $tarifaLista = false;
                array_push($errores, "La fecha de alta debe ser anterior a la fecha de baja");
            }

            if($_POST["tarifaBase"] < 0 || $_POST["tarifaBase"] > 999){
                $tarifaLista = false;
                array_push($errores, "La tarifa base debe de ser de 0 a 999");
            }

            if(!preg_match("/^[a-z]{3,15}$/", strtolower($_POST["usuario"]))){
                $tarifaLista = false;
                array_push($errores, "El nombre de usuario debe de tener una longitud de 3 a 15 caracteres");
            } 
            
            if(!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)){
                $tarifaLista = false;
                array_push($errores, "El correo no es valido");
            }

             
            foreach($errores as $error){
                echo $error . "<br/>";
            }
            
            return $tarifaLista;
        }

        function crearTarifas(int $tarifaBase, int $porcentajeMax): Array{
            $tarifas = [];

            for ($mes = 1; $mes <= 24; $mes++) {
                $porcentaje = round(($mes * ($porcentajeMax / 100)) / 24, 2);
                $precioMes =  $tarifaBase - ($tarifaBase * $porcentaje);
                $precioAnual = 12 * $precioMes;
                $tarifaNueva = ["numeroDelMes" => $mes, "precioMensual" => $precioMes, "precioAnual" => $precioAnual];
                array_push($tarifas, $tarifaNueva);
            }

            return $tarifas;
        }

        function moverImagenes(string $nombreImagen): void{
            if(!file_exists("views/images/imagenesID")){
                mkdir("views/images/imagenesID");
            }
            
            move_uploaded_file($_FILES["imagen"]["tmp_name"], "views/images/imagenesID/" . $nombreImagen);
        }
    ?>
</main>
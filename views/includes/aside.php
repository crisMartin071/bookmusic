<!DOCTYPE html>
<aside>
    <h4>Cantantes tendencias:</h4>
    <ul>
        <?php 
            $contenido = file_get_contents("views/dataFiles/cantantes.json");
            $cantantes = json_decode($contenido, true);

            if(count($cantantes) <= 5){
                foreach($cantantes as $cantante):?>
                    <div>
                        <a>
                            <img src="views/images/<?php echo $cantante["imagen"]?>">
                        </a>
                        <p><?php echo $cantante["nombre"] ;?></p>     
                    </div> 
                <?php endforeach;
            }else{
                for($contador = 0; $contador < 5; $contador++):?>
                    <div>
                        <a>
                            <img src="views/images/<?php echo $cantantes[$contador]["imagen"] ?>">
                        </a>
                        <p><?php echo $cantantes["contador"]["nombre"] ;?></p>
                    </div> 
                <?php endfor;
            }
        ?>
    </ul>
</aside>
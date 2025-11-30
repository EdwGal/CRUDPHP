<?php
if (!empty($_POST['btn_update'])) {
    if(!empty($_POST['licencia']) and !empty($_POST['nombre']) and !empty($_POST['numdni']) and !empty($_POST['Categoria']) and !empty($_POST['expiracion'])) {
       $id_conductor = $_POST['id'];
       $licencia = $_POST['licencia'];
       $nombre = $_POST['nombre'];
       $numdni = $_POST['numdni'];
       $Categoria = $_POST['Categoria'];
       $expiracion = $_POST['expiracion'];
       
       $sql = $conexion->query("UPDATE driver SET numlicencia_driver='$licencia', nombre_driver='$nombre', numdni_driver='$numdni', categoria_driver='$Categoria', fech_exp_lic='$expiracion' WHERE id_driver= $id_conductor");
         if($sql==true){
             header("location: index.php");         
            }else{
              echo '<div class="alert alert-danger">Error al modificar el usuario</div>';
            }
    } else {
        echo '<div class="alert alert-warning">Debe llenar todos los campos</div>';
    }

}


?>